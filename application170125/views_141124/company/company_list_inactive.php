<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	.form-check-input{
		margin-left: 0;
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
                                In-Active Company List
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body table-responsive">
                	<?php $this->load->view("layout/flash_messages"); ?>
					<!--begin: Datatable -->
					<table id="sample_1" class="table table-bordered display nowrap" style="width:100%">
						<thead>
							<tr> 
								<th>
									Id
								</th>
		                        <th title="Field #2">
									Creation Date
								</th>
								<th title="Field #2">
									Name
								</th>
								<th title="Field #3">
									Industry Name
								</th>
								<th>
									Admin Name
								</th>
								<th>
									Admin Email
								</th>
								<th>Deletion Date</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
								if($company_list !=''){
									foreach ($company_list as $key => $value) {
										$company_admindata = $this->CompanyModel->getCompanyAdminDetail($value->company_id);
							?>
							<tr> 
								<td><?=$value->company_id;?></td>  
                    			<td><?=date("d M, Y",strtotime($value->created_at));?></td>
								<td><?=$value->company_name;?></td>
								<td><?=$value->industry_name;?></td>
								<td><?=$company_admindata !='' ? $company_admindata->firstname." ".$company_admindata->lastname : "";?></td>
								<td><?=$company_admindata !='' ? $company_admindata->email : "";?></td>
								<td><?=date("d M, Y",strtotime($value->deleted_at));?></td>
								<td>
									<form action="<?= site_url('admin/company/in-active/delete'); ?>" method="POST" style="display:inline;">
										<input type="hidden" name="csrf_token" value="<?= $csrf; ?>" />
										<input type="hidden" name="company_id" value="<?= $this->Sitefunction->encrypt($value->company_id) ?>" />
										<button type="submit" class="btn action_btn" onclick="return confirm('Are you sure you want to delete?')">
											<i class="fa fa-trash-o deleteIcon" title="Delete"></i>
										</button>
									</form>
									<a class="btn action_btn" href="<?=site_url();?>admin/company/CompanyController/activeCompany?company_id=<?=$value->company_id;?>"><i class="flaticon-interface editIcon" title="Active"></i></a>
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
    </div>
</div>		
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	$('#datepicker_todate').datepicker({ dateFormat: 'mm/dd/yyyy' });
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        "drawCallback": function( settings ) {
            $(".company_status_change").bootstrapSwitch();
            $(".company_notification_change").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on("click", ".cronIcon", function(e){
    	e.preventDefault();
    	var company_id = $(this).attr('rel');
    	if(company_id){
    		$.ajax({
                type:'get',
                url: site_url+'admin/company/CompanyController/get_cron_users',
                data: { company_id:company_id },
                success:function(response){
                    $(".ajax_data_div").html(response);
                    $('#ajax_data_modal').modal('toggle');
                }
            });
    	}
    });
    $('#sample_1').on('switchChange.bootstrapSwitch', '.company_notification_change', function(event, state) {
	  	var status = event.target.checked;
	    var company_id = $(this).attr("rel");

	    status = status == true ? 1 : 0;
	    
	    $.ajax({
			type: 'GET',
			url: site_url+"admin/company/CompanyController/changeNotificationStatus",
			data:{notification_status:status,company_id:company_id},	
			success:function(data){
				//location.reload();
			}
		});
	});
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
