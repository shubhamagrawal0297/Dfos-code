<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>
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
                                Shift Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="shift_form" method="post" action="<?=site_url('admin/shift/insert');?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($shift_id)) { ?>
                        <input type="hidden" name="shift_id" value="<?=$shift_id;?>">
                    <?php } ?>	                    

                    <div class="m-portlet__body">
                        
                    	<!-- <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Site Name <span class="required-star">*</span>
                            </label>
                            <select class="form-control m-select2" name="site_id" id="siteList" required>
                                <option value="">---Select Site----</option>
                                <?php

                                foreach ($site_list as $key => $value) {
                                ?>
                                    <option value="<?=$value->site_id;?>" <?=isset($department_id) && $value->site_id == $edit_data->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div> -->

                      <!--   <div class="form-group m-form__group row">
							<label for="example-text-input" class="form-label">
								Plant <span class="required-star">*</span>
							</label>
							<select class="form-control m-select2" id="plantList" name="plant_id" required>
								
							</select>
						</div> -->

                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Name <span class="required-star">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($shift_id) ? $edit_data->shift_name : '';?>" id="example-email-input" name="shift_name" required="">
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/shift/list" class="btn btn-secondary">
						                Cancel
						            </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>Name</th>
						<th>Plant</th>
						<th>
							Action
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($shift_list) && $shift_list !=''){
							foreach ($shift_list as $key => $value) {
					?>
					<tr>
						<td><?=$value->shift_name;?></td>
                        <td><?=$value->plant_name;?></td>
						<td>
							<a href="<?=site_url();?>admin/shift/list/?shift_id=<?=$value->shift_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
							<a href="<?=site_url();?>admin/shift/delete/<?=$value->shift_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$edit_data->site_id;?>";
	var plant_id = "<?=$edit_data->plant_id;?>";
</script>	
<?php } ?>	
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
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
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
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

<?php if($user_role == 4) { ?>
<script type="text/javascript">
	var site_id = "<?=$SITE_ID;?>";
	getPlantList(site_id);
</script>
<?php } ?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
	$('#siteList, #siteList1').select2({
		placeholder:"Select Site"
    }); 
    $('#plantList, #plantList1').select2({
		placeholder:"Select Plant"
    });
</script>

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$edit_data->site_id;?>";
	getPlantList(site_id);
</script>	
<?php } ?>	