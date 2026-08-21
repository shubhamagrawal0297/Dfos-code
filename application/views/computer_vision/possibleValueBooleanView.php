<style>
    div#sample_2_wrapper{
		width: 100% !important;
		margin-top: 0 !important;
	}
    .addNewKpiRow { margin-top: 16px; margin-bottom: 13px;}
</style>
<form name="limitForm" method="post" action="<?=site_url();?>admin/computervision/ComputerVisionController/tagBooleanControlLimitAdd">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

    <?php 
    $alias_list = $this->Sitefunction->getIdWiseDataAllData("tbl_boolean_tag_alias","tag_id",$tag_id); //echo "<pre>";print_r($alias_list); ?>
    <input type="hidden" name="tag_id" value="<?=$tag_id;?>">
    <input type="hidden" name="resource_id" value="<?=$resource_id; ?>">
    <div class="m-portlet__body">
        <table class="table table-bordered resourceTbl mb-0" id="sample_2" style="width: 100% !important;">
            <thead>
                <tr>
                    <th>Actual Value</th>
                    <th>Alias</th>
                    <th>Description</th>
                    <th>Target/Min</th>
                    <th align="center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($alias_list)) {
                    foreach ($alias_list as $a_key => $a_row) { ?>
                        <tr>
                            <td>
                                <input type="hidden" name="id[<?=$a_key;?>]" value="<?=$a_row->id;?>">
                                <input type="text" placeholder="Enter Title" class="form-control" name="actual_val[<?=$a_key;?>]" value="<?=($a_row->actual_value != '' ? $a_row->actual_value : 0);?>" >
                            </td>
                            <td>
                                <input type="text" placeholder="Enter Dashboard URL" class="form-control" name="alias[<?=$a_key;?>]" value="<?=(!empty($a_row->alias_value) ? $a_row->alias_value : '');?>" >
                            </td>
                            <td>
                                <input type="text" placeholder="Enter Description" class="form-control" name="discription[<?=$a_key;?>]" value="<?=(!empty($a_row->description) ? $a_row->description : '');?>" >
                            </td>
                            <td>
                                <input type="text" placeholder="Enter Target" class="form-control" name="target_min[<?=$a_key;?>]" value="<?=(!empty($a_row->minutes_target) ? $a_row->minutes_target : '');?>" >
                            </td>
                            <td align="center">
                                <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeLabel" onclick="functionRemoveLabel(this)" data-id="<?=$a_row->id;?>" data-rel="<?=$tag_id;?>" />
                                <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeLabel" onclick="functionRemoveLabel(this)" data-id="<?=$a_row->id;?>" data-rel="<?=$tag_id;?>"></i> -->
                            </td>
                        </tr>
                    <?php } 
                } else { ?>
                    <tr>
                        <td>
                            <input type="text" placeholder="Enter Title" class="form-control m-input" name="actual_val[]" >
                        </td>
                        <td>
                            <input type="text" placeholder="Enter Dashboard URL" class="form-control m-input" name="alias[]" >
                        </td>
                        <td>
                            <input type="text" placeholder="Enter Description" class="form-control m-input" name="discription[]" >
                        </td>
                        <td>
                            <input type="text" placeholder="Enter Target" class="form-control m-input" name="target_min[]" value="" >
                        </td>
                        <td>
                            
                        </td>
                    </tr>
                <?php } 
                ?>
            </tbody>
        </table>
        <div class="row">
            <div class="col-12">
                <button type="button" class="btn btn-add addNewKpiRow" data-id="<?=$value->tag_id;?>" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
            </div>
        </div>
        <!-- <div class="text-right"><strong style="text-decoration: underline;cursor: pointer;" class="addNewKpiRow" data-id="<?=$value->tag_id;?>" data-rel="checkboxOptionTable" >Add New Value</strong></div> -->
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
		<div class="m-form__actions">
			<div class="row">
				<div class="col-12">
					<button type="Submit" class="btn btn-success">
						Submit
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
</form>
<script>
    $(".addNewKpiRow").click(function(){
        var data_id = $(this).data("id");
        var table_id = "#table_"+data_id;

        var table_html = '<tr><td><input type="text" placeholder="Enter Title" class="form-control m-input" name="actual_val[]" ></td><td><input type="text" placeholder="Enter Dashboard URL" class="form-control m-input" name="alias[]" ></td><td><input type="text" placeholder="Enter Description" class="form-control m-input" name="discription[]" ></td><td><input type="text" placeholder="Enter Target" class="form-control m-input" name="target_min[]" value="" ></td><td align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeLabel" onclick="functionRemoveLabel(this)" data-id="" data-rel="'+data_id+'"></i></td></tr>';
        $('#sample_2').append(table_html);
    });
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
</script>