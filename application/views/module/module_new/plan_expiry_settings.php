<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<div class="m-content">
	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption row" style="display: inline-flex;">
                        <div class="m-portlet__head-title col-md-6 mt-4">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Plan Expiry Alert Add
                            </h3>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="<?=site_url('admin/module/list/controls/');?><?=$module_id;?>" class="btn btn-blueButton mt-4" >Back</a>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form action="<?=site_url();?>admin/module/ModuleController/alertDataStore" method="post">
                    <input type="hidden" name="module_id" value="<?=$module_id;?>">
                    <input type="hidden" name="id" value="<?=($id ?? 0);?>">
                    <input type="hidden" name="alert_type" value="plan_expiry" >
                    <div class="m-portlet__body">
						<div class="row">
                            <div class="col-md-5">
                                <div class="form-group m-form__group">
                                    <label class="form-label">Resources</label>
                                    <select class="form-control m-input" id="resourceId" name="resource_ids[]" multiple required style="width: 100%;">
                                        <!-- <option value="">Select Resource</option> -->
                                        <?php foreach ($machine_list as $mkey => $mvalue) : ?>
                                            <option value="<?=$mvalue->location_id?>" <?=(!empty($resource_edit_id) && is_array($resource_edit_id) && in_array($mvalue->location_id,$resource_edit_id) ? 'selected' : '');?> ><?=$mvalue->location_name?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group m-form__group">
                                    <label class="form-label">Users</label>
                                    <select class="form-control m-input" id="userId" name="user_ids[]" multiple required style="width: 100%;">
                                        <!-- <option value="">Select Users</option> -->
                                        <?php foreach ($users as $ukey => $uvalue) : ?>
                                            <option value="<?=$uvalue->user_id?>" <?=(!empty($resource_edit_id) && is_array($user_edit_id) && in_array($uvalue->user_id,$user_edit_id) ? 'selected' : '');?> ><?=$uvalue->username?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label><input type="checkbox" id="checkAllUsers" name="checkAllUsers"> Select All</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group m-form__group">
                                    <label class="form-label">Before Expiry Minutes</label>
                                    <input class="form-control m-input" type="number" min="5" max="100" name="time_duration" value="<?=(!empty($edit_data) && !empty($edit_data->time_duration) ? $edit_data->time_duration : 0 );?>" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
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
						<th>Id</th>
                        <th>Creation Date</th>
						<th>Resources</th>
						<th>Users</th>
						<th>Before Expiry Minutes</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($alert_data)) : ?>
                        <?php foreach ($alert_data as $key => $value) : ?>
                            <?php 
                                $user_name = $this->ModuleModel->get_alert_users($value->user_ids);
                                $resource_name = $this->ModuleModel->get_alert_resources($value->resource_ids);
                            ?>
                            <tr> 
                                <td><?=$key+1;?></td>  
                                <td><?=date("d M, Y",strtotime($value->created_at));?></td>
                                <td><?=$resource_name;?></td>
                                <td><?=$user_name;?></td>
                                <td><?=$value->time_duration;?></td>
                                <td>
                                    <a href="<?=site_url();?>admin/module/plan/expiry/alert/<?=$module_id?>?id=<?=$value->id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
                                    <a href="<?=site_url();?>admin/module/offline/machine/delete/<?=$value->id;?>"><i class="fa fa-trash-o deleteIcon"  onclick="return confirm('Are you sure you want to delete?')" title="delete"></i></a>
                                    
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif;?>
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

    $("#resourceId").select2({
        placeholder: 'Select Resources.'
    });
    $("#userId").select2({
        placeholder: 'Select Users.'
    });
    $("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#resourceId > option").prop("selected", "selected");
            $("#resourceId").trigger("change");
	    }else{
	    	$("#resourceId").val('').change();
	    }
	});

    $("#checkAllUsers").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#userId > option").prop("selected", "selected");
            $("#userId").trigger("change");
	    }else{
	    	$("#userId").val('').change();
	    }
	});
</script>