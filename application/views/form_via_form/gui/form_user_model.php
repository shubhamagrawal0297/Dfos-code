<form action="<?= site_url('admin/formviaform/assigned-users/store'); ?>" method="post" class="sf-user-assign-form">
    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
    <!-- //@mitesh@30042026#BulkAddRemoveFormUsers -->
    <input type="hidden" name="is_bulk" value="<?= $is_bulk; ?>">
    <input type="hidden" name="bulk_type" value="<?= $bulk_type; ?>">
    <!-- //end@mitesh@30042026#BulkAddRemoveFormUsers -->
    <div class="m-portlet__body">
        <div class="sf-user-filter-card">
            <h4 class="sf-user-filter-card__title">
                <span>&#128269;</span> Filter Users
            </h4>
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
                
                <div class="form-group m-form__group col-md-3">
                    <button type="button" class="btn btn-success filter_user">Apply Filter</button>
                </div>
                
                <div class="form-group m-form__group col-md-12">
                    <div class="sf-user-note">
                        <strong>Note:</strong>
                        <span>The designation and department are only used to filter the user list. They won’t stay selected after you Submit.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="sf-user-select-card">
            <div class="sf-user-select-card__head">
                <label class="clone-text mb-0" for="assigned_users_list">Users</label>
                <div class="fm_select_all_user">
                    <div class="m-checkbox-list">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" class="checked_user" id="select_all_check">
                            <span></span>
                            Select All
                        </label>
                    </div>
                </div>
            </div>
            <!-- //@mitesh@30042026#BulkAddRemoveFormUsers - added required attribute -->
            <select class="form-control m-select2 assigned_users_list" id="assigned_users_list" name="assigned_users_list[]" multiple style="width: 100%;" required>
                <?php
                foreach ($user_list as $key => $value) { 
                    $selected = (is_array($active_users) && in_array($value->user_id, $active_users)) ? "selected" : "";
                    if($is_bulk){ //@mitesh@30042026#BulkAddRemoveFormUsers
                        $selected = "";
                    }
                ?>
                    <option value="<?=$value->user_id;?>" data-designation="<?=$value->user_designation?>" data-department="<?=$value->department?>" <?=$selected;?> ><?=$value->name;?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="sf-user-modal__footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="Submit" class="btn btn-success sf-user-submit-btn">
                    Submit
                </button>
            </div>
        </div>
    </div>
</form>

<script>
   $(document).ready(function() {
    $('#user_designation, #user_department').select2({
        placeholder: "Select option",
        width: '100%'
    });
    var $select = $('#assigned_users_list').select2({
        width: '100%',
        placeholder: "Search and select users"
    });

    $(document).on('change', '.checked_user', function() {
        if ($(this).is(':checked')) {
            $select.find('option:enabled').prop('selected', true);
        } else {
            $select.find('option').prop('selected', false);
        }
        $select.trigger('change');
    });

    $select.on('select2:unselect', function (e) {
        $('.checked_user').prop('checked', false);
    });
});

    $(document).ready(function() {
        $('.filter_user').on('click', function() {
            var selectedDesignations = $('#user_designation').val() || [];
            var selectedDepartments = $('#user_department').val() || [];
            var $userList = $('#assigned_users_list');

            var validSelected = [];

            $('#assigned_users_list option').each(function() {
                var $option = $(this);
                var department = $option.data('department');
                var designation = $option.data('designation');

                var matchDept = (selectedDepartments.length === 0 || selectedDepartments.includes(department));
                var matchDesig = (selectedDesignations.length === 0 || selectedDesignations.includes(designation));
                var shouldShow = matchDept && matchDesig;

                if (shouldShow) {
                    $option.prop('disabled', false).show();
                    
                    if ($option.is(':selected')) {
                        validSelected.push($option.val());
                    }
                } else {
                    $option.prop('disabled', true).hide();
                    $option.prop('selected', false); 
                }
            });

            $userList.val(validSelected);

            $userList.select2('destroy');
            $userList.select2({
                placeholder: "Search and select users",
                width: '100%',
                escapeMarkup: function(markup) { return markup; } 
            });

            $userList.trigger('change');
        });
    });

</script>
