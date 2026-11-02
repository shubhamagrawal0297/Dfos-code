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
                               <?=(!empty($company) && $company->company_name != '' ? $company->company_name.'('.$company_id.')/' : '');?>JOBs Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url('admin/company/CompanyController/addComapnyJobs');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					
					<input type="hidden" name="company_id" value="<?=$company_id;?>">
					<input type="hidden" name="id" value="<?=(!empty($edit_data) && $edit_data->id != '' ? $edit_data->id : '');?>">
					<input type="hidden" name="job_url" id="job_url" value="<?=(!empty($edit_data) && $edit_data->job_url != '' ? $edit_data->job_url : '');?>">
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12">
								<div class="form-group" style="width:100%;">
									<label>JOB URL</label>
									<!-- <input type="text" name="job_url" class="form-control m-input" value="<?=(!empty($edit_data) && $edit_data->job_url != '' ? $edit_data->job_url : '');?>" placeholder="https://"> -->
									<select class="form-control m-input" name="job_id" id="job_id">
										<option value="">Select Job</option>
										<?php if(!empty($jobtype) && $jobtype != false) : ?>
											<?php foreach ($jobtype as $jkey => $jrow) : ?>
												<option value="<?=$jrow->id;?>" <?=(!empty($edit_data) && $edit_data->job_id == $jrow->id ? 'selected' : '');?> ><?=$jrow->job_url;?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="row col-md-12">
								<div class="form-group" style="width:100%;">
									<label>Remark</label>
									<input type="text" name="remark" class="form-control m-input" value="<?=(!empty($edit_data) && $edit_data->job_remark != '' ? $edit_data->job_remark : '');?>" placeholder="">
								</div>
							</div>
						</div>
						<div class="row">
                            <div class="col-12 text-right">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url();?>admin/company/list" class="btn btn-secondary"> Cancel</a>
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
						<th>ID No.</th>
                        <th title="Field #2">
							Job Id
						</th>
						<th title="Field #2">
							Jobs
						</th>
						<th>Remark</th>
						<th title="Field #3">
							View More
						</th>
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
							$icount = 0;
							foreach ($jobList as $key => $row) {
								$icount++;
					?>
					<tr>   
                        <td>
                          	<?=$icount;?>
                        </td>
                        <td>
                          	<?=$row->jobid;?>
                        </td>
						<td>
							<?=$row->job_url;?><?=(!empty($company_id) ? $company_id : '');?>
						</td>
						<td>
							<?=$row->job_remark;?>
						</td>
						<td>
							<a class="btn action_btn" href="<?=site_url('admin/company/job/view')?>?job_id=<?=$row->id;?>"><i class="fa fa-eye editIcon" aria-hidden="true"></i></a>
						<!-- 	<a class="btn action_btn" data-toggle="modal" data-target="#joblog<?=$row->id;?>" href="javascript:void(0)"><i class="fa fa-eye editIcon" aria-hidden="true"></i></a>
							<div class="modal fade" id="joblog<?=$row->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">
                                                Job ID#<strong><?=$row->id;?></strong>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">
                                                    &times;
                                                </span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-bordered tblLog"  id="jobTable_<?=$row->id;?>">
                                            	<thead>
                                            		<tr>
                                            			<th>Id</th>
                                            			<th>Job Id</th>
                                            			<th>Created At</th>
                                            		</tr>
                                            	</thead>
                                            	<tbody>
                                            		<?php $log_list = $this->Sitefunction->getIdWiseDataAllData("tbl_company_job_log","job_id",$row->id);
                                            		if(!empty($log_list) && $log_list != false){
                                            			foreach ($log_list as $lkey => $lrow) { ?>
                                            				<tr>
                                            					<td><?=$lrow->id;?></td>
                                            					<td><?=$lrow->job_id;?></td>
                                            					<td><?=$lrow->created_at;?></td>
                                            				</tr>
                                            				
                                            			<?php }
                                            		}
                                            		?>
                                            		<tr></tr>
                                            	</tbody>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
						</td>
						<td>
							<div class="form-group m-form__group row">
								<div class="col-lg-9 col-md-9 col-sm-12">
									<input data-switch="true" type="checkbox" class="job_status_change"  name="job_status" data-on-text="Active" data-handle-width="70" data-off-text="InActive" rel="<?=$row->id;?>" <?=$row->job_status == "1" ? 'checked="checked"' : '';?> data-on-color="brand" >
								</div>
							</div>
						</td>
						<td>
							<a class="btn action_btn" href="<?=site_url();?>admin/company/job/add?company_id=<?=$row->company_id;?>&job_id=<?=$row->id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>

							<a class="btn action_btn" href="<?=site_url('admin/company/CompanyController/deleteJob');?>/<?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o"></i></a>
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
			url: site_url+"admin/company/CompanyController/updatedStatus",
			data:{job_status:status,job_id:job_id},	
			success:function(data){
				//location.reload();
			}
		});
	});

	$("#job_id").on("change", function(){
		var jjob_url = $(this).find(":selected").text();
		$("#job_url").val(jjob_url);
		// alert(jjob_url);
	});
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>