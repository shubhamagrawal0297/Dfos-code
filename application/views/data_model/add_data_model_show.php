<div class="m-portlet__body p-0">
    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/data/mode/store');?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <div class="m-portlet__body">
            <table id="sample_2" class="table table-bordered resourceTbl" style="width:100%;">
                <thead>
                    <tr>
                        <th>Data Model Name</th>
                        <!-- <th>Data Model Table Name</th> -->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="hidden" value="<?=(!empty($edit_data) ? (int) $edit_data->data_model_id : '');?>" name="id[]">
                            <?php //@Nilesh@15102026## - Encode the data model name so quotes and tags stay inside the value ?>
                            <input class="form-control m-input" type="text" value="<?= htmlspecialchars(!empty($edit_data) ? (string) $edit_data->data_model_name : '', ENT_QUOTES, 'UTF-8'); ?>" id="data_model_name" name="data_model_name[]" rel="<?= (int) ($edit_data->data_model_id ?? 0); ?>" required >
                            
                        </td>
                        <!-- <td>
                            <input class="form-control m-input" type="text" value="<?=!empty($edit_data) ? $edit_data->data_model_table_name : '';?>" id="data_model_table_name" name="data_model_table_name[]" required >
                        </td> -->
                        <td align="center">
                            <img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id="<?= (!empty($edit_data) ? $edit_data->data_model_id : ''); ?>">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="m-portlet__foot m-portlet__foot--fit">
            <div class="m-form__actions">
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-add addNewRow" id="btnAddUser" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
                        <button type="Submit" class="btn btn-success">Submit</button>
                        <button type="button"  class="btn btn-secondary  " data-dismiss="modal" >Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
     var j = 0;
	$(".addNewRow").on("click", function() {
		j++;
		var rowHtml = '<tr><td><input type="hidden" value="" name="id[]"><input class="form-control m-input" type="text" value="" id="data_model_name" name="data_model_name[]" rel="" required ></td><td align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id=""></td></tr>';
		$("#sample_2").append(rowHtml);
	});
	$("#sample_2").on('click', '.deleteRow', function() {
		var id = $(this).attr("data-id");
		if (typeof id != 'undefined' && id != '') {
			var dtConfirmTarget = $(this);
//@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
				dtConfirmTarget.parent().parent().remove();
				delete_mould(id);
			
    }
});
		} else {
			$(this).parent().parent().remove();
		}
	});

	function delete_mould(id) {
        let url = site_url + "admin/data/model/add";
		$.ajax({
			type: 'get',
			url: site_url + "admin/data/model/delete/" + id,
			data: {
				id: id
			},
			success: function(data) {
				window.location.replace(url);
			}
		});
	}
</script>
<script>
	$(document).on("blur", "input[name='data_model_name[]']", function () {
		var input = $(this);
		var columnName = input.val().trim();
		var data_model_id = input.attr('rel');

		if (columnName === "") return;

		//@Nilesh@15102026## - Reject characters that can break the field or run as markup
		input.closest("td").find(".error-msg").remove();
		if (!/^[A-Za-z0-9][A-Za-z0-9 _-]*$/.test(columnName)) {
			input.after('<span class="error-msg text-danger">Data model name can contain only letters, numbers, spaces, hyphens, and underscores.</span>');
			input.addClass("is-invalid");
			return;
		}
		input.removeClass("is-invalid");

		$.ajax({
			url: "<?= site_url('admin/data_model/DataModelController/check_model_exists'); ?>",
			type: "POST",
			dataType: "json",
			data: {
				data_model_id : data_model_id,
				column_name: columnName,
			},
			success: function (res) {
				// Remove previous error
				input.closest("td").find(".error-msg").remove();

				if (res.status === "error") {
					input.after('<span class="error-msg text-danger">' + res.message + '</span>');
					input.addClass("is-invalid");
					input.val('');
				} else {
					input.removeClass("is-invalid");
				}
			}
		});
	});
	//@Nilesh@15102026## - Block a data model name that contains characters outside the allowed set
	$("#machineAddEditView form").off("submit.dataModelName").on("submit.dataModelName", function (e) {
		var isValid = true;
		$(this).find(".error-msg").remove();
		$(this).find("input[name='data_model_name[]']").each(function () {
			var columnName = $.trim($(this).val());
			if (!/^[A-Za-z0-9][A-Za-z0-9 _-]*$/.test(columnName)) {
				isValid = false;
				$(this).addClass("is-invalid");
				$(this).after('<span class="error-msg text-danger">Data model name can contain only letters, numbers, spaces, hyphens, and underscores.</span>');
			}
		});
		if (!isValid) {
			e.preventDefault();
		}
	});
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
