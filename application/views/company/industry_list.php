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
                                Industry Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url();?>admin/industry/add" method="post">

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php
						if(isset($industry_id) && $industry_id){
					?>
					<input type="hidden" name="industry_id" value="<?=$industry_id;?>">
					
					<?php } ?>
					
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12 industryAdd">
								
								<div class="col-md-12">
									<div class="form-group">
										<label>Industry Name</label>
										<input class="form-control m-input" type="text" placeholder="Industry name" name="industry_name[]" value="<?=isset($industry_id) ? $edit_data->industry_name : "";?>" required="">
									</div>
								</div>
								
							</div>
						</div>


						<div class="row">
                            <div class="col-8 text-left">
                            	<?php if(empty($edit_data)){ ?>
                            	<strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                            	<?php } ?>
                            </div>
                            <div class="col-4 text-right">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url();?>admin/material/sku/material/production/list" class="btn btn-secondary"> Cancel</a>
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
			<table id="sample_1" class=" table-bordered display nowrap" >
				<thead>
					<tr> 
						<th>
							Id
						</th>
                        <th title="Field #2">
							Industry Name
						</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($industry_list !=''){
							foreach ($industry_list as $key => $value) {
					?>
					<tr> 
						<td>
							<?=$value->industry_id;?>
						</td>  
						<td>
							<?=$value->industry_name;?>
						</td>
						
						<td>
							<a href="<?=site_url();?>admin/industry/list?industry_id=<?=$value->industry_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
							<a href="<?=site_url();?>admin/industry/delete?industry_id=<?=$value->industry_id;?>"><i class="fa fa-trash-o deleteIcon"  onclick="return confirm('Are you sure you want to delete this industry')" title="delete"></i></a>
						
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
<div class="modal fade" id="ajax_data_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Cron User Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="ajax_data_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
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

    var j = 1;
    $(".addNewRow").on("click", function (){
    	j++;
    	var rowHtml = '<div class="col-md-12"><div class="form-group"><input class="form-control m-input" type="text" placeholder="Industry name" name="industry_name[]" required=""></div></div>';
    	$(".industryAdd").append(rowHtml);
    });
  
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
