<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<br>
            <div class="m-portlet__head-caption row" style="display:flex;">
            	<div class="col-md-6">
	                <div class="m-portlet__head-title">
	                    <span class="m-portlet__head-icon m--hide">
	                        <i class="la la-gear"></i>
	                    </span>
	                    <h3 class="m-portlet__head-text">
	                        Company JOBs
	                    </h3>
	                </div>
	            </div>
	            <div class="col-md-6 text-right">
	            	<a class="btn btn-success" href="<?=site_url('admin/company/job/type/add');?>">Add Job Type</a>
	            </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>     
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
						<th>
							Company Base URL
						</th>
						<th>
							Company logo
						</th>
						<th>
							Action
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($company_list !=''){
							foreach ($company_list as $key => $value) {
								$company_admindata = $this->CompanyModel->getCompanyAdminDetail($value->company_id);
					?>
					<tr>   
                        <td>
                           <?=date("d M, Y",strtotime($value->created_at));?>
                        </td>
						<td>
							<?=$value->company_name;?>
						</td>
						<td>
							<?=$value->industry_name;?>
						</td>
						<td>
							<?=$company_admindata !='' ? $company_admindata->firstname." ".$company_admindata->lastname : "";?>
						</td>
						<td>
							<?=$company_admindata !='' ? $company_admindata->email : "";?>
						</td>
						<td>
							<?=$value->company_base_url;?>
						</td>
						<td>
							<?php
								$company_logo_url = IMAGES_UPLOAD_DISPLAY_PATH."company_logos/".$value->company_logo;
								if($value->company_logo && file_exists($company_logo_url)):
							?>
								<img src="<?=site_url().$company_logo_url;?>" width="100" height="100">
							<?php endif;?>
						</td>
						<td>
							<a href="<?=site_url('admin/company/job/add');?>?company_id=<?=$value->company_id;?>"><i class="fa fa-tasks editIcon" title="JOBs"></i></a>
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
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
