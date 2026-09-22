<style type="text/css">
	div#sample_2_wrapper{
		width: 100% !important;
		margin-top: 0 !important;
	}
	#sample_2 th:nth-child(1), #sample_2 td:nth-child(1) {
        min-width: 150px;
		max-width: 150px;
    }
	#sample_2 th:nth-child(5) {
        max-width: 40px !important;
		text-align: center;
    }
	#sample_2 tr td:nth-child(5) {
        text-align: center;
    }
	.addNewRow { margin-top: 16px; margin-bottom: 13px;}
	.select2-container { display: inline;}
</style>
<div class="modal-header">
    <h5 class="modal-title">Machine : <?=$machine_data->location_name ?? '';?> / Map Resource Operator</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body">
	<div class="row">
	    <div class="col-md-12">
	        <?php $this->load->view("layout/flash_messages"); ?>
			<form class="m-login__form m-form" action="<?=site_url('admin/digital_twin_new/DigitalTwinNewMachineController/uploadUserRole');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<input type="hidden" name="machine_id" value="<?=$machine_id;?>">
				<div class="m-portlet__body">
					<table class="table table-bordered resourceTbl mb-0" id="sample_2" style="width: 100% !important;">
                        <thead>
                            <tr>
                                <th>Assign Operator</th>
                                <th>Planning</th>
                                <th>Downtime</th>
                                <th>Rejection</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($operator_data)) : ?>
                                <?php foreach ($operator_data as $key => $row) : ?>
                                    <tr>
                                        <td>
                                            <input type="hidden" name="operator_id[<?=$key;?>]" value="<?=$row->operator_id;?>" >
                                           	<select class="form-control m-input" name="operator_user_id[<?=$key;?>]" data-placeholder="Select Operator">
                                           		<option value="">Select Operator</option>
                                           		<?php if(!empty($users_list)) : ?>
                                           			<?php foreach ($users_list as $ukey => $uvalue) : ?>
                                           				<option value="<?=$uvalue->user_id;?>" <?=$row->operator_user_id == $uvalue->user_id ? 'selected' : '';?>  ><?=$uvalue->firstname;?> <?=$uvalue->lastname;?></option>
                                           			<?php endforeach; ?>
                                           		<?php endif; ?>
                                           	</select>
                                           
                                        </td>
                                        <td>
                                        	<div class="m-form__group form-group">
												<div class="m-checkbox-list">
													<label class="m-checkbox m-checkbox--brand">
														<input type="checkbox" value="1" name="planning_role[<?=$key;?>]" <?=$row->planning_role == 1 ? 'checked' : '';?> >Planning Role
														<span></span>
													</label>
												</div>
											</div>
                                        </td>
                                        <td>
                                            <div class="m-form__group form-group">
												<div class="m-checkbox-list">
													<label class="m-checkbox m-checkbox--brand">
														<input type="checkbox" value="1" name="downtime_role[<?=$key;?>]" <?=$row->downtime_role == 1 ? 'checked' : '';?> >Downtime Role
														<span></span>
													</label>
												</div>
											</div>
                                        </td>
                                        <td>
                                            <div class="m-form__group form-group">
												<div class="m-checkbox-list">
													<label class="m-checkbox m-checkbox--brand">
														<input type="checkbox" value="1" name="rejection_role[<?=$key;?>]" <?=$row->rejection_role == 1 ? 'checked' : '';?> >Rejection Role
														<span></span>
													</label>
												</div>
											</div>
                                        </td>
                                        <td>
											<img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="checkboxOptionTable" data-id="<?=$row->operator_id;?>" />
                                            <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id="<?=$row->operator_id;?>"></i> -->
                                        </td>
                                       </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                           		<tr>
                                    <td>
                                        <input type="hidden" name="operator_id[1]" value="" >
                                       	<select class="form-control m-input" name="operator_user_id[1]" data-placeholder="Select Operator">
                                       		<option value="">Select Operator</option>
                                       		<?php if(!empty($users_list)) : ?>
                                       			<?php foreach ($users_list as $ukey => $uvalue) : ?>
                                       				<option value="<?=$uvalue->user_id;?>" ><?=$uvalue->firstname;?> <?=$uvalue->lastname;?></option>
                                       			<?php endforeach; ?>
                                       		<?php endif; ?>
                                       	</select>
                                    </td>
                                    <td>
                                    	<div class="m-form__group form-group">
											<div class="m-checkbox-list">
												<label class="m-checkbox m-checkbox--brand">
													<input type="checkbox" value="1" name="planning_role[1]">Planning Role
													<span></span>
												</label>
											</div>
										</div>
                                    </td>
                                    <td>
                                        <div class="m-form__group form-group">
											<div class="m-checkbox-list">
												<label class="m-checkbox m-checkbox--brand">
													<input type="checkbox" value="1" name="downtime_role[1]">Downtime Role
													<span></span>
												</label>
											</div>
										</div>
                                    </td>
                                    <td>
                                        <div class="m-form__group form-group">
											<div class="m-checkbox-list">
												<label class="m-checkbox m-checkbox--brand">
													<input type="checkbox" value="1" name="rejection_role[1]" >Rejection Role
													<span></span>
												</label>
											</div>
										</div>
                                    </td>
                                    <td>
										<img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="checkboxOptionTable" data-id="" />
                                        <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id=""></i> -->
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
					<div class="row">
						<div class="col-12">
							<button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
						</div>
					</div>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
					<div class="m-form__actions">
						<div class="row">
							<div class="col-12">
								<button type="Submit" class="btn btn-success">
									Submit
								</button>
								<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
							</div>
						</div>
					</div>
				</div>

				<!-- <div class="row">
					<table class="table table-bordered" id="sample_2" style="width: 100% !important;">
                        <thead>
                            <tr>
                                <th>Assign Operator</th>
                                <th>Planning</th>
                                <th>Downtime</th>
                                <th>Rejection</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($operator_data)) : ?>
                                <?php foreach ($operator_data as $key => $row) : ?>
                                    <tr>
                                        <td>
                                            <input type="hidden" name="operator_id[<?=$key;?>]" value="<?=$row->operator_id;?>" >
                                           	<select class="form-control m-input" name="operator_user_id[<?=$key;?>]">
                                           		<option value="">Select Operator</option>
                                           		<?php if(!empty($users_list)) : ?>
                                           			<?php foreach ($users_list as $ukey => $uvalue) : ?>
                                           				<option value="<?=$uvalue->user_id;?>" <?=$row->operator_user_id == $uvalue->user_id ? 'selected' : '';?>  ><?=$uvalue->firstname;?> <?=$uvalue->lastname;?></option>
                                           			<?php endforeach; ?>
                                           		<?php endif; ?>
                                           	</select>
                                           
                                        </td>
                                        <td>
                                        	<div class="m-form__group form-group">
												<div class="m-checkbox-list">
													<label class="m-checkbox m-checkbox--brand">
														<input type="checkbox" value="1" name="planning_role[<?=$key;?>]" <?=$row->planning_role == 1 ? 'checked' : '';?> >Planning Role
														<span></span>
													</label>
												</div>
											</div>
                                        </td>
                                        <td>
                                            <div class="m-form__group form-group">
												<div class="m-checkbox-list">
													<label class="m-checkbox m-checkbox--brand">
														<input type="checkbox" value="1" name="downtime_role[<?=$key;?>]" <?=$row->downtime_role == 1 ? 'checked' : '';?> >Downtime Role
														<span></span>
													</label>
												</div>
											</div>
                                        </td>
                                        <td>
                                            <div class="m-form__group form-group">
												<div class="m-checkbox-list">
													<label class="m-checkbox m-checkbox--brand">
														<input type="checkbox" value="1" name="rejection_role[<?=$key;?>]" <?=$row->rejection_role == 1 ? 'checked' : '';?> >Rejection Role
														<span></span>
													</label>
												</div>
											</div>
                                        </td>
                                        <td>
                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id="<?=$row->operator_id;?>"></i>
                                        </td>
                                       </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                           		<tr>
                                    <td>
                                        <input type="hidden" name="operator_id[1]" value="" >
                                       	<select class="form-control m-input" name="operator_user_id[1]">
                                       		<option value="">Select Operator</option>
                                       		<?php if(!empty($users_list)) : ?>
                                       			<?php foreach ($users_list as $ukey => $uvalue) : ?>
                                       				<option value="<?=$uvalue->user_id;?>" ><?=$uvalue->firstname;?> <?=$uvalue->lastname;?></option>
                                       			<?php endforeach; ?>
                                       		<?php endif; ?>
                                       	</select>
                                    </td>
                                    <td>
                                    	<div class="m-form__group form-group">
											<div class="m-checkbox-list">
												<label class="m-checkbox m-checkbox--brand">
													<input type="checkbox" value="1" name="planning_role[1]">Planning Role
													<span></span>
												</label>
											</div>
										</div>
                                    </td>
                                    <td>
                                        <div class="m-form__group form-group">
											<div class="m-checkbox-list">
												<label class="m-checkbox m-checkbox--brand">
													<input type="checkbox" value="1" name="downtime_role[1]">Downtime Role
													<span></span>
												</label>
											</div>
										</div>
                                    </td>
                                    <td>
                                        <div class="m-form__group form-group">
											<div class="m-checkbox-list">
												<label class="m-checkbox m-checkbox--brand">
													<input type="checkbox" value="1" name="rejection_role[1]" >Rejection Role
													<span></span>
												</label>
											</div>
										</div>
                                    </td>
                                    <td>
                                        <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id=""></i>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
				</div>
				<div class="row">
		            <div class="col-12 text-right">
		            	<hr>
		            	<strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable" >Add New Value</strong>
		                <button type="Submit" class="btn btn-success">
		                    Submit
		                </button>
		            </div>
		        </div> -->
			</form>
	    </div>
	</div>
</div>
<script type="text/javascript">
	$('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    <?php if(!empty($operator_data)) : ?>
    	var index = "<?=count($operator_data);?>";
    <?php else : ?>
    	var index = 1;
    <?php endif; ?>
    $(".cloneTableRow").click(function(){
    	index++;
        $("#sample_2").append('<tr><td><input type="hidden" name="operator_id['+index+']" value="" ><select class="form-control m-input" name="operator_user_id['+index+']" data-placeholder="Select Operator"><option value="">Select Operator</option><?php if(!empty($users_list)) : ?><?php foreach ($users_list as $ukey => $uvalue) : ?><option value="<?=$uvalue->user_id;?>" ><?=$uvalue->firstname;?> <?=$uvalue->lastname;?></option><?php endforeach; ?><?php endif; ?></select></td><td><div class="m-form__group form-group"><div class="m-checkbox-list"><label class="m-checkbox m-checkbox--brand"><input type="checkbox" value="1" name="planning_role['+index+']">Planning Role<span></span></label></div></div></td><td><div class="m-form__group form-group"><div class="m-checkbox-list"><label class="m-checkbox m-checkbox--brand"><input type="checkbox" value="1" name="downtime_role['+index+']">Downtime Role<span></span></label></div></div></td><td><div class="m-form__group form-group"><div class="m-checkbox-list"><label class="m-checkbox m-checkbox--brand"><input type="checkbox" value="1" name="rejection_role['+index+']" >Rejection Role<span></span></label></div></div></td><td><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="checkboxOptionTable" data-id="" /></td></tr>');
		
		$('select[name^="operator_user_id"]').select2({
			placeholder: "Select Operator",
			dropdownParent: $(this).closest('.modal-content'),
		});
    });
    $(document).on('click','.removeCloneRow',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined'){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                removeCloneRowFromDatabase(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });

    function removeCloneRowFromDatabase(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/digital_twin_new/DigitalTwinNewMachineController/deleteUserRole",
            data: {id:id},
            success: function (data) {

            }
        });
    }
</script>