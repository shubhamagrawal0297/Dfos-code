<style>
.checked_user {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

/* Optional: Make the text slightly larger to match */
.fm_select_all_user label {
    font-size: 14px;
    line-height: 1;
}
/* This hides any disabled options from the Select2 dropdown result list */
.select2-results__option[aria-disabled=true] {
    display: none !important;
}
</style>
<form action="<?= site_url('admin/formviaform/assigned-users/store'); ?>" method="post">
    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="form-group m-form__group col-md-5">
                <label>Designation</label>
                <select name="user_designation[]" id="user_designation" class="form-control" multiple style="width: 100%;">
                    <?php
                    foreach ($user_designation as $key => $value) 
                    {
                    ?>
                    <option value="<?=$value->user_designation;?>"><?=$value->user_designation;?></option>
                    <?php 
                    } 
                    ?>
                </select>
            </div>
            <div class="form-group m-form__group col-md-4">
                <label>Department</label>
                <select name="user_department[]" id="user_department" class="form-control" multiple style="width: 100%;">
                    <?php
                    foreach ($user_department as $key => $value) 
                    {
                    ?>
                    <option value="<?=$value->department;?>"><?=$value->department;?></option>
                    <?php 
                    } 
                    ?>
                </select>
            </div>
            
            <div class="form-group m-form__group col-md-3 pt-3">
                <button type="button" class="btn btn-primary filter_user mt-4">Apply Filter</button>
            </div>
            
            <div class="form-group m-form__group col-md-12">
                <span><b>Note:</b> The designation and department are only used to filter the user list. They won’t stay selected after you commit.</span>
            </div>
            <!-- //end@mitesh@26082025#FlowyUserNodeFilter -->
            
        </div>
        <div class="row">
            <div class="col-md-12">
                <label class="clone-text" for="remark">Users</label>
                <select class="form-control m-select2 assigned_users_list" id="assigned_users_list" name="assigned_users_list[]" multiple style="width: 100%;">
                    <?php
                    foreach ($user_list as $key => $value) { 
                        $selected = (is_array($active_users) && in_array($value->user_id, $active_users)) ? "selected" : "";
                    ?>
                        <!-- <option value="<?= $value->user_id; ?>" <?= $selected; ?>><?= $value->name; ?></option> -->
                        <option value="<?=$value->user_id;?>" data-designation="<?=$value->user_designation?>" data-department="<?=$value->department?>" <?=$selected;?> ><?=$value->name;?></option>
                    <?php } ?>
                </select>
                <div class="fm_select_all_user mt-2 d-flex align-items-center">
                    <input type="checkbox" class="checked_user" id="select_all_check">
                    <label for="select_all_check" class="ml-2 mb-0" style="cursor: pointer;">
                        Select All
                    </label>
                </div>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
   $(document).ready(function() {
    // 1. Initialize your Select2
    var $select = $('#assigned_users_list').select2({
        width: '100%'
    });

    // 2. Define the "Select All" logic
    $(document).on('change', '.checked_user', function() {
        if ($(this).is(':checked')) {
            // Select all options
            // $select.find('option').prop('selected', true);
            $select.find('option:enabled').prop('selected', true);
        } else {
            // Unselect all options
            // $select.find('option').prop('selected', false);
            $select.find('option').prop('selected', false);
        }
        // CRITICAL: Trigger change so Select2 updates the UI tags
        $select.trigger('change');
    });

    // 3. Sync the "Select All" checkbox when tags are removed manually
    $select.on('select2:unselect', function (e) {
        // If any single user is removed manually, the "Select All" is no longer true
        $('.checked_user').prop('checked', false);
    });
});

    $(document).ready(function() {
    $('.filter_user').on('click', function() {
        var selectedDesignations = $('#user_designation').val() || [];
        var selectedDepartments = $('#user_department').val() || [];
        var $userList = $('#assigned_users_list');

        // 1. Get currently selected values that match the NEW filter
        var validSelected = [];

        $('#assigned_users_list option').each(function() {
            var $option = $(this);
            var department = $option.data('department');
            var designation = $option.data('designation');

            // Logic: Does this option match the filters?
            var matchDept = (selectedDepartments.length === 0 || selectedDepartments.includes(department));
            var matchDesig = (selectedDesignations.length === 0 || selectedDesignations.includes(designation));
            var shouldShow = matchDept && matchDesig;

            if (shouldShow) {
                // Keep it visible and enabled
                $option.prop('disabled', false).show();
                
                // If it was already selected by the user, keep it in the "selected" array
                if ($option.is(':selected')) {
                    validSelected.push($option.val());
                }
            } else {
                // Completely disable and hide
                $option.prop('disabled', true).hide();
                $option.prop('selected', false); 
            }
        });

        // 2. Set the value to only include valid, visible selections
        $userList.val(validSelected);

        // 3. RE-INITIALIZE Select2 
        // Destroying and re-init forces Select2 to pick up the 'disabled' and 'hidden' properties
        $userList.select2('destroy');
        $userList.select2({
            placeholder: "Select User",
            width: '100%',
            // This is the key: it tells Select2 not to show disabled options in the results
            escapeMarkup: function(markup) { return markup; } 
        });

        // Trigger change to refresh UI
        $userList.trigger('change');
    });
});

    $(document).ready(function() {
        $('.filter_user1222').on('click', function() {
            // 1. Get selected values from the filter dropdowns (returns arrays)
            var selectedDesignations = $('#user_designation').val() || [];
            var selectedDepartments = $('#user_department').val() || [];
            var $selectedUserId = $('#assigned_users_list');
            var validSelected = [];

            // 2. Loop through each option in the User List
            $('#assigned_users_list option').each(function() {

                var $option = $(this);
                var department = $option.data('department');
                var designation = $option.data('designation');

                 // Check if any department/designation is selected
                var shouldShow = 
                    (selectedDepartments.length === 0 || selectedDepartments.includes(department)) && 
                    (selectedDesignations.length === 0 || selectedDesignations.includes(designation));
                
                if (shouldShow && $option.is(':selected')) {
                    validSelected.push($option.val()); // keep it selected
                }

                $option.toggle(shouldShow).prop('disabled', !shouldShow);

            });

            $selectedUserId.val(validSelected);

            // Reinitialize Select2 after updating options
            $selectedUserId.select2('destroy').select2({
                placeholder: "Select User"
            });

        });
    });

      $(".demo").click(function() {
            var dataId = $(this).attr("data-id");
            var $userModel = $("#model_user_" + dataId);
            var $selectedUserId = $userModel.find('#assigned_users_list');
            var selectedDepartments = $userModel.find('#user_department').val();
            var selectedDesignations = $userModel.find('#user_designation').val();

            var validSelected = [];

            // Show all options by default
            $selectedUserId.find('option').each(function() {
                var $option = $(this);
                var department = $option.data('department');
                var designation = $option.data('designation');

                // Check if any department/designation is selected
                var shouldShow = 
                    (selectedDepartments.length === 0 || selectedDepartments.includes(department)) && 
                    (selectedDesignations.length === 0 || selectedDesignations.includes(designation));
                
                if (shouldShow && $option.is(':selected')) {
                    validSelected.push($option.val()); // keep it selected
                }

                $option.toggle(shouldShow).prop('disabled', !shouldShow);
            });

            $selectedUserId.val(validSelected);

            // Reinitialize Select2 after updating options
            $selectedUserId.select2('destroy').select2({
                placeholder: "Select User"
            });
        });
</script>