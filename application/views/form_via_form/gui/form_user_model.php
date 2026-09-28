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
                <label class="clone-text mb-0" for="assigned_users_list">Select User</label>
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
            <select class="form-control m-select2 assigned_users_list" id="assigned_users_list" name="assigned_users_list[]" multiple style="width: 100%;">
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
            <div class="sf-user-select-error" role="alert">Please select at least one user from the list.</div>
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
   function getSfUserSelect2Parent($select) {
        var $card = $select.closest('.sf-user-select-card, .sf-user-filter-card');
        if ($card.length) {
            return $card;
        }

        var $modalBody = $select.closest('.sf-user-modal__body');
        if ($modalBody.length) {
            return $modalBody;
        }

        var $modal = $('#users_mainform_model');
        return $modal.length ? $modal : $(document.body);
    }

    function initSfUserSelect2($select, options) {
        var config = $.extend({
            width: '100%',
            dropdownParent: getSfUserSelect2Parent($select),
            minimumResultsForSearch: Infinity
        }, options || {});

        $select.select2(config);

        $select.off('select2:open.sfUserAlign').on('select2:open.sfUserAlign', function() {
            var $el = $(this);
            $el.closest('.sf-user-select-card, .sf-user-filter-card').addClass('is-select2-open');
            window.requestAnimationFrame(function() {
                alignSfUserSelect2Dropdown($el);
            });
        });

        $select.off('select2:close.sfUserAlign').on('select2:close.sfUserAlign', function() {
            $(this).closest('.sf-user-select-card, .sf-user-filter-card').removeClass('is-select2-open');
        });
    }

    function alignSfUserSelect2Dropdown($select) {
        var instance = $select.data('select2');
        if (!instance || !instance.$dropdown || !instance.$container) {
            return;
        }

        var $container = instance.$container;
        var $dropdown = instance.$dropdown;
        var $parent = instance.options.get('dropdownParent');

        if (!$parent || !$parent.length) {
            return;
        }

        if ($parent.css('position') === 'static') {
            $parent.css('position', 'relative');
        }

        var containerOffset = $container.offset();
        var parentOffset = $parent.offset();

        $dropdown.css({
            position: 'absolute',
            top: (containerOffset.top - parentOffset.top + $container.outerHeight()) + 'px',
            left: (containerOffset.left - parentOffset.left) + 'px',
            width: $container.outerWidth() + 'px',
            marginTop: 0,
            marginBottom: 0
        });
    }

   $(document).ready(function() {
    var $userModal = $('#users_mainform_model');

    initSfUserSelect2($('#user_designation'), {
        placeholder: "Select option"
    });
    initSfUserSelect2($('#user_department'), {
        placeholder: "Select option"
    });

    var $select = $('#assigned_users_list');
    initSfUserSelect2($select, {
        placeholder: "Search and select users",
        closeOnSelect: false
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

            if ($userList.hasClass('select2-hidden-accessible')) {
                $userList.select2('destroy');
            }

            initSfUserSelect2($userList, {
                placeholder: "Search and select users",
                closeOnSelect: false,
                escapeMarkup: function(markup) { return markup; }
            });

            $userList.trigger('change');
        });
    });

    function sfUserAssignHasSelection($form) {
        var selectedUsers = $form.find('#assigned_users_list').val();
        return selectedUsers && selectedUsers.length > 0;
    }

    function sfUserAssignClearError($form) {
        $form.find('.sf-user-select-error').hide();
        $form.find('.sf-user-select-card').removeClass('is-invalid');
    }

    $(document).off('change.sfUserAssign', '#assigned_users_list').on('change.sfUserAssign', '#assigned_users_list', function() {
        var $form = $(this).closest('.sf-user-assign-form');
        if (sfUserAssignHasSelection($form)) {
            sfUserAssignClearError($form);
        }
    });

    $('.sf-user-assign-form').off('submit.sfUserAssign').on('submit.sfUserAssign', function(e) {
        var $form = $(this);
        var $btn = $form.find('.sf-user-submit-btn');

        if (!sfUserAssignHasSelection($form)) {
            e.preventDefault();
            $form.find('.sf-user-select-card').addClass('is-invalid');
            $form.find('.sf-user-select-error').show();
            return false;
        }

        sfUserAssignClearError($form);

        if ($btn.prop('disabled')) {
            e.preventDefault();
            return false;
        }

        var isRemove = $('#users_mainform_model').attr('data-mode') === 'remove';
        var loadingText = isRemove ? 'Removing...' : 'Assigning...';

        $btn.prop('disabled', true).addClass('is-submitting');
        if (!$btn.data('original-text')) {
            $btn.data('original-text', $.trim($btn.text()));
        }
        $btn.text(loadingText);
    });

</script>
