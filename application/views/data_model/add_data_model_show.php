<div class="m-portlet__body p-0">
    <form id="dataModelAddForm" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/data/mode/store');?>">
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
                            <input class="form-control m-input" type="text" value="<?= htmlspecialchars(!empty($edit_data) ? (string) $edit_data->data_model_name : '', ENT_QUOTES, 'UTF-8'); ?>" id="data_model_name" name="data_model_name[]" rel="<?= (int) ($edit_data->data_model_id ?? 0); ?>">
                            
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
                        <?php //@Nilesh@19102026## - Shown when every row is removed so Submit does not leave this page ?>
                        <span id="dataModelNoRowMessage" class="error" style="display:none;">Add at least one data model.</span>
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
		var rowHtml = '<tr><td><input type="hidden" value="" name="id[]"><input class="form-control m-input" type="text" value="" id="data_model_name_' + j + '" name="data_model_name[]" rel=""></td><td align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id=""></td></tr>';
		$("#sample_2").append(rowHtml);
		syncDataModelEmptyRows();
	});
	$("#sample_2").on('click', '.deleteRow', function() {
		var id = $(this).attr("data-id");
		if (typeof id != 'undefined' && id != '') {
			var dtConfirmTarget = $(this);
			//@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
			showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
				if (result.isConfirmed) {
					dtConfirmTarget.parent().parent().remove();
					syncDataModelEmptyRows();
					delete_mould(id);
				}
			});
		} else {
			$(this).parent().parent().remove();
			syncDataModelEmptyRows();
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
	//@Nilesh@19102026## - Blank and disallowed names are checked by jQuery Validate, not the browser tooltip
	$.validator.addMethod("dataModelNameChars", function (value, element, param) {
		if (value === "") {
			return true;
		}
		return param.test(value);
	}, "Data model name can contain only letters, numbers, spaces, hyphens, and underscores.");

	var $dataModelAddForm = $("#dataModelAddForm");
	//@Nilesh@19102026## - True only while the Submit button is being pressed, so blur does not steal that click
	var dataModelSubmitPressed = false;
	$dataModelAddForm.off("mousedown.dataModelSubmit").on("mousedown.dataModelSubmit", ":submit", function (event) {
		dataModelSubmitPressed = true;
		//@Nilesh@27112026## - Leave the name field focused. Moving focus runs its blur check and Chrome drops this click.
		event.preventDefault();
	});
	$(document).off("mouseup.dataModelSubmit").on("mouseup.dataModelSubmit", function () {
		setTimeout(function () {
			dataModelSubmitPressed = false;
		}, 0);
	});

	function showDataModelExistsError(input, message) {
		input.closest("td").find(".error-msg").remove();
		input.after('<span class="error-msg text-danger">' + message + '</span>');
		input.addClass("is-invalid");
	}

	//@Nilesh@19102026## - Edit rows keep their id on the hidden field when the stored name is blank
	function dataModelRowId(input) {
		var relId = $.trim(input.attr("rel") || "");
		if (relId !== "" && relId !== "0") {
			return relId;
		}
		return $.trim(input.closest("tr").find("input[name='id[]']").val() || "");
	}

	//@Nilesh@19102026## - No name rows means nothing to save. Keep the modal open and block Submit.
	function syncDataModelEmptyRows() {
		var hasRows = $dataModelAddForm.find("input[name='data_model_name[]']").length > 0;
		var $button = $dataModelAddForm.find(":submit");
		var $message = $("#dataModelNoRowMessage");
		if (hasRows) {
			$message.hide();
			if ($dataModelAddForm.data("saving") !== 1) {
				$button.prop("disabled", false);
			}
			return;
		}
		$message.css("display", "block");
		$button.prop("disabled", true);
	}

	function setDataModelSubmitLoading(isLoading) {
		var $button = $dataModelAddForm.find(":submit");
		if (isLoading) {
			if (!$button.data("originalText")) {
				$button.data("originalText", $button.html());
			}
			$button.prop("disabled", true).text("Submitting...");
			return;
		}
		$button.prop("disabled", false);
		if ($button.data("originalText")) {
			$button.html($button.data("originalText"));
		}
	}

	//@Nilesh@19102026## - Same name typed on more than one row in this form
	function duplicateDataModelBatchMessage(rowNumbers) {
		if (rowNumbers.length < 2) {
			return "";
		}
		if (rowNumbers.length === 2) {
			return "Duplicate name in rows " + rowNumbers[0] + " and " + rowNumbers[1] + ".";
		}
		var last = rowNumbers[rowNumbers.length - 1];
		var earlier = rowNumbers.slice(0, -1).join(", ");
		return "Duplicate name in rows " + earlier + " and " + last + ".";
	}

	function showDuplicateDataModelNames(inputs) {
		var rowsByName = {};
		$(inputs).each(function (index) {
			var name = $.trim($(this).val()).toLowerCase();
			if (name === "") {
				return;
			}
			if (!rowsByName[name]) {
				rowsByName[name] = [];
			}
			rowsByName[name].push({ input: this, row: index + 1 });
		});
		var hasDuplicate = false;
		$.each(rowsByName, function (name, rows) {
			if (rows.length < 2) {
				return;
			}
			hasDuplicate = true;
			var rowNumbers = [];
			$.each(rows, function (index, row) {
				rowNumbers.push(row.row);
			});
			var message = duplicateDataModelBatchMessage(rowNumbers);
			$.each(rows, function (index, row) {
				showDataModelExistsError($(row.input), message);
			});
		});
		return hasDuplicate;
	}

	//@Nilesh@19102026## - Confirm every name is free, then continue or stop the save
	function confirmDataModelNames(inputs, index, onDone) {
		if (index >= inputs.length) {
			onDone(true);
			return;
		}
		var input = $(inputs[index]);
		$.ajax({
			url: "<?= site_url('admin/data_model/DataModelController/check_model_exists'); ?>",
			type: "POST",
			dataType: "json",
			data: {
				data_model_id: dataModelRowId(input),
				column_name: $.trim(input.val())
			},
			success: function (res) {
				if (!res || res.status === "error") {
					showDataModelExistsError(input, (res && res.message) ? res.message : "Unable to save the data model. Please try again.");
					onDone(false);
					return;
				}
				input.closest("td").find(".error-msg").remove();
				input.removeClass("is-invalid");
				confirmDataModelNames(inputs, index + 1, onDone);
			},
			error: function () {
				showDataModelExistsError(input, "Unable to save the data model. Please try again.");
				onDone(false);
			}
		});
	}

	var dataModelValidator = $dataModelAddForm.validate({
		onkeyup: false,
		//@Nilesh@19102026## - Leave blur to the name check below. Plugin blur rewrites the field and cancels the first Submit click
		onfocusout: false,
		errorElement: "span",
		errorClass: "error",
		rules: {
			"data_model_name[]": {
				required: true,
				dataModelNameChars: /^[A-Za-z0-9][A-Za-z0-9 _-]*$/,
				normalizer: function (value) {
					var trimmed = $.trim(value);
					this.value = trimmed;
					return trimmed;
				}
			}
		},
		messages: {
			"data_model_name[]": {
				required: "Data Model Name is required."
			}
		},
		highlight: function (element) {
			$(element).addClass("is-invalid");
		},
		unhighlight: function (element) {
			$(element).removeClass("is-invalid");
		},
		errorPlacement: function (error, element) {
			error.css("display", "block");
			error.insertAfter(element);
		},
		//@Nilesh@19102026## - One Submit click validates, checks the name, then posts the existing save
		submitHandler: function (form) {
			if ($dataModelAddForm.data("saving") === 1) {
				return;
			}
			var nameInputs = form.querySelectorAll("input[name='data_model_name[]']");
			//@Nilesh@19102026## - An empty table has nothing to post. Do not send the save request.
			if (!nameInputs.length) {
				syncDataModelEmptyRows();
				return;
			}
			$(nameInputs).closest("td").find(".error-msg").remove();
			//@Nilesh@19102026## - Stop a repeated name in this submit before any save request
			if (showDuplicateDataModelNames(nameInputs)) {
				return;
			}
			$dataModelAddForm.data("saving", 1);
			setDataModelSubmitLoading(true);
			confirmDataModelNames(nameInputs, 0, function (canSave) {
				if (!canSave) {
					$dataModelAddForm.data("saving", 0);
					setDataModelSubmitLoading(false);
					return;
				}
				form.submit();
			});
		}
	});
	//@Nilesh@19102026## - Every added row uses the same field name, so check each one
	dataModelValidator.checkForm = function () {
		this.prepareForm();
		var elements = this.findByName("data_model_name[]");
		this.currentElements = elements;
		for (var i = 0; i < elements.length; i++) {
			this.check(elements[i]);
		}
		return this.valid();
	};

	$(document).off("focusout.dataModelName", "input[name='data_model_name[]']").on("focusout.dataModelName", "input[name='data_model_name[]']", function () {
		//@Nilesh@19102026## - Submit already owns this click. Do not check or redraw the field here
		if (dataModelSubmitPressed || $dataModelAddForm.data("saving") === 1) {
			return;
		}
		var input = $(this);
		var columnName = $.trim(input.val());
		var data_model_id = dataModelRowId(input);
		input.val(columnName);
		input.closest("td").find(".error-msg").remove();

		//@Nilesh@19102026## - A blank stored name is not a failed rename. Leave the field for the user to fill.
		if (columnName === "") {
			return;
		}

		if (!input.valid()) {
			return;
		}

		$.ajax({
			url: "<?= site_url('admin/data_model/DataModelController/check_model_exists'); ?>",
			type: "POST",
			dataType: "json",
			data: {
				data_model_id : data_model_id,
				column_name: columnName,
			},
			success: function (res) {
				//@Nilesh@19102026## - Ignore a late reply if the user already typed a replacement name
				if ($.trim(input.val()) !== columnName) {
					return;
				}
				input.closest("td").find(".error-msg").remove();

				if (res.status === "error") {
					input.after('<span class="error-msg text-danger">' + res.message + '</span>');
					input.addClass("is-invalid");
				} else {
					input.removeClass("is-invalid");
				}
			}
		});
	});
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
