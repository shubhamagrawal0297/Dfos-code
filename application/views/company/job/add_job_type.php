<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	table.tblLog > thead, table.tblLog > thead > tr{
		background: rgb(30,62,158) !important;
	    color: white;
	    vertical-align: middle;
	    border: 0;
	}
</style>
<div class="m-content">

	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                              	JOBs Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url('admin/company/CompanyController/addJobsType');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					
					<input type="hidden" name="id" value="<?=(!empty($edit_data) && $edit_data->id != '' ? $edit_data->id : '');?>">
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12">
								<div class="form-group" style="width:100%;">
									<label>JOB URL</label>
									<input type="text" name="job_url" class="form-control m-input" value="<?=(!empty($edit_data) && $edit_data->job_url != '' ? $edit_data->job_url : '');?>" placeholder="https://">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="row col-md-12">
								<div class="form-group" style="width:100%;">
									<label>JOB Type</label>
									<input type="text" name="job_type" class="form-control m-input" value="<?=(!empty($edit_data) && $edit_data->job_type != '' ? $edit_data->job_type : '');?>" placeholder="">
								</div>
							</div>
						</div>
						<div class="row">
                            <div class="col-12 text-right">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url('admin/company/job/list');?>" class="btn btn-secondary"> Cancel</a>
                            </div>
                        </div>
					</div>
				</form>
            </div>
        </div>
    </div>

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>     
                        <th title="Field #2">
							Job Id
						</th>
						<th title="Field #2">
							Jobs
						</th>
						<th>Job Type</th>
						<th>
							Status
						</th>
						<th>
							Action
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(!empty($jobList) && $jobList !=''){
							foreach ($jobList as $key => $row) {
					?>
					<tr>   
                        <td>
                          	<?=$row->id;?>
                        </td>
						<td>
							<?=$row->job_url;?>
						</td>
						<td>
							<?=$row->job_type;?>
						</td>
						<td>
							<div class="form-group m-form__group row">
								<div class="col-lg-9 col-md-9 col-sm-12">
									<input data-switch="true" type="checkbox" class="job_status_change"  name="job_status" data-on-text="Active" data-handle-width="70" data-off-text="InActive" rel="<?=$row->id;?>" <?=$row->job_status == "1" ? 'checked="checked"' : '';?> data-on-color="brand" >
								</div>
							</div>
						</td>
						<td>
							<a class="btn action_btn" href="<?=site_url();?>admin/company/job/type/add?job_id=<?=$row->id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
							<a class="btn action_btn" href="<?=site_url('admin/company/CompanyController/deleteJobType');?>/<?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o"></i></a>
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
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        "drawCallback": function( settings ) {
            $(".job_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_1').on('switchChange.bootstrapSwitch', '.job_status_change', function(event, state) {
	  	var status = event.target.checked;
	    var job_id = $(this).attr("rel");

	    status = status == true ? 1 : 0;
	    
	    $.ajax({
			type: 'GET',
			url: site_url+"admin/company/CompanyController/updateJobTypeStatus",
			data:{job_status:status,job_id:job_id},	
			success:function(data){
				//location.reload();
			}
		});
	});
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>