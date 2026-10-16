<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .editIcon, .deleteIcon{
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .action_btn{
        display: initial !important;
        background: rgba(239,239,239) !important;
    }
    .action_btn:hover{
        text-decoration: none;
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
                                Bulk <?=$dylabels->area_label;?> Upload
                            </h3>
                        </div>
                    </div>
                </div>

                <?php if($this->session->flashdata('success_csv')) { ?>
                    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
                    </div> 
                <?php  } ?>

                <?php if($this->session->flashdata('error_csv')){  ?>
                    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
                    </div> 
                <?php } ?>

                <form class="m-form m-form--fit m-form--label-align-right" id="dep_form" method="post" action="<?=site_url();?>admin/department/csv/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="m-portlet__body">
                    		<?php if(isset($department_list_menu) && $department_list_menu !=''){ ?>

                        	<input type="hidden" name="department_list_menu" value="<?=$department_list_menu;?>">

                        	<?php if($user_role == 2 || $user_role == 1) { ?>
                        	<div class="form-group m-form__group col-6 row">
                                <label for="example-email-input" class="form-label">
                                    Site Name <span class="required-star">*</span>
                                </label>
                                <select class="form-control m-select2" name="site_id" id="siteList1" required="">
                                    <option value="">---Select Site----</option>
                                    <?php

                                    foreach ($site_list as $key => $value) {
                                    ?>
                                        <option value="<?=$value->site_id;?>" <?=isset($department_id) && $value->site_id == $edit_data->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <?php } else { ?>
                            	<input type="hidden" name="site_id" value="<?=$SITE_ID;?>">
                            <?php } ?>

                            <?php if($user_role == 2 || $user_role == 1 || $user_role == 4) { ?>

                            <div class="form-group m-form__group col-6 row">
								<label for="example-text-input" class="form-label">
									Plant <span class="required-star">*</span>
								</label>
								<select class="form-control m-select2" id="plantList1" name="plant_id" required>
									
								</select>
							</div>

							<?php } else { ?>
                            	<input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                            <?php } ?>

                        <?php }else { ?>
                        	<input type="hidden" name="site_id" value="<?=$site_id;?>">
                            <input type="hidden" name="plant_id" value="<?=$plant_id;?>">
                        <?php } ?>
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <input class="form-control m-input" type="file" value="" accept=".csv" name="department_csv_file" placeholder="Upload Department" required="" style="margin-bottom:10px;">
                                <a  href="<?=site_url();?>sample_csv/department_sample.csv" download>Download sample file</a>
                            </div>
                            <div class="col-3">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
                                <?=$dylabels->area_label;?> Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="dept_form" method="post" action="<?=site_url();?>admin/department/insert">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($department_id)) { ?>
                        <input type="hidden" name="department_id" value="<?=$department_id;?>">
                    <?php } ?>	                    

                    <div class="m-portlet__body">
                        
                        <?php if(isset($department_list_menu) && $department_list_menu !=''){ ?>

                        	<input type="hidden" name="department_list_menu" value="<?=$department_list_menu;?>">

                        	<?php if($user_role == 2 || $user_role == 1) { ?>
                        	<div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Site Name <span class="required-star">*</span>
                                </label>
                                <select class="form-control m-select2" name="site_id" id="siteList" required="">
                                    <option value="">---Select Site----</option>
                                    <?php

                                    foreach ($site_list as $key => $value) {
                                    ?>
                                        <option value="<?=$value->site_id;?>" <?=isset($department_id) && $value->site_id == $edit_data->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <?php } else { ?>
                            	<input type="hidden" name="site_id" value="<?=$SITE_ID;?>">
                            <?php } ?>

                            <?php if($user_role == 2 || $user_role == 1 || $user_role == 4) { ?>

                            <div class="form-group m-form__group row">
								<label for="example-text-input" class="form-label">
									Plant <span class="required-star">*</span>
								</label>
								<select class="form-control m-select2" id="plantList" name="plant_id" required>
									
								</select>
							</div>

							<?php } else { ?>
                            	<input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                            <?php } ?>

                        <?php }else { ?>
                        	<input type="hidden" name="site_id" value="<?=$site_id;?>">
                            <input type="hidden" name="plant_id" value="<?=$plant_id;?>">
                        <?php } ?>

                        <?php if($user_role == 2){?>
                        <div class="form-group m-form__group row">
                            <label class="form-label"><?=$dylabels->area_label;?> owner <span class="required-star">*</span></label>
                            <select class="form-control m-select2" name="area_owner[]" id="area_owner" multiple="" required>
                                <?php
                                    foreach ($plantadmins as $key => $value) {
                                ?>
                                    <option value="<?=$value->user_id;?>" <?=isset($department_id) && is_array($edit_data->area_owner) && in_array($value->user_id, $edit_data->area_owner) ? "selected" : "";?>><?=$value->name;?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                        <?php } ?>

                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Name <span class="required-star">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($department_id) ? $edit_data->department_name : '';?>" id="example-email-input" name="department_name" required="">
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
                                    <a href="<?=site_url();?>admin/department/list" class="btn btn-secondary">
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
                        <th>Controls</th>
						<th>Name</th>
						<?php if(isset($department_list_menu) && $department_list_menu !='')
                        {
                            echo "<th>Plant</th>";
                        }
                        ?>
                        <th><?=$dylabels->area_label;?> owner</th>
						<th>
							Status
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($department_list) && $department_list !=''){
							foreach ($department_list as $key => $value) {
                                $area_owner_name = $this->User->getUsernamesFromIds($value->area_owner);
					?>
					<tr>
                        <td>
                            <?php $update_plant_id = isset($department_list_menu) ? "" : $value->plant_id; ?>

                            <a class="btn action_btn" href="<?=site_url();?>admin/department/list/<?=$update_plant_id;?>?department_id=<?=$value->department_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a class="btn action_btn" href="<?=site_url();?>admin/department/delete/<?=$value->department_id;?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
						<td><?=$value->department_name;?></td>
						<?php if(isset($department_list_menu) && $department_list_menu !='')
                        {
                            echo "<td>".$value->plant_name."</td>";
                        }
                        ?>
                        <td><?=$area_owner_name;?></td>
						<td>
							<div class="form-group m-form__group row">
								<div class="col-lg-9 col-md-9 col-sm-12">
									<input data-switch="true" type="checkbox" class="department_status_change"  name="status" data-on-text="Active" data-handle-width="70" data-off-text="InActive" rel="<?=$value->department_id;?>" <?=$value->status == 0 ? 'checked="checked"' : '';?> data-on-color="brand" >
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
        "drawCallback": function( settings ) {
            $(".department_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            },
            {
                bSortable: false,
                aTargets: [ -2 ]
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
            "drawCallback": function( settings ) {
                $(".department_status_change").bootstrapSwitch();
            },
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                },
                {
                    bSortable: false,
                    aTargets: [ -2 ]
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
    $('#area_owner').select2({
        placeholder:"Select Owner"
    });
</script>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
	$('#sample_1').on('switchChange.bootstrapSwitch', '.department_status_change', function(event, state) {
	  	var status = event.target.checked;
	    var department_id = $(this).attr("rel");

	    status = status == true ? 0 : 1;
	    
	    $.ajax({
			type: 'GET',
			url: site_url+"admin/department/changeStatus/",
			data:{status:status,department_id:department_id},	
			success:function(data){
			     location.reload();
			}
		});
	});
</script>

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$edit_data->site_id;?>";
	getPlantList(site_id);
</script>	
<?php } ?>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
