<?php //@maulik@04102024 - ##editoption
//@maulik@17102024 - ##workflowassignusers new view created
?>
<style type="text/css">
    #sub_form tbody td,
    #secondary_form tbody td {
        max-width: 750px !important;
        min-width: 250px !important;
        white-space: normal;
    }

    #sub_form thead tr th,
    #secondary_form thead tr th {
        max-width: 750px !important;
        min-width: 250px !important;
        white-space: normal;
        border: 1px solid #ddd;
    }

    #sub_form tbody td,
    #secondary_form tbody td {
        max-width: 150px !important;
        min-width: 150px !important;
        white-space: normal;
        border: 1px solid #ddd;
    }

    .secondary_form_model_div,
    .sub_form_model_div {
        height: 350px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 16px;
    }

    /* @pravesh @10052024 @rename of secondary form name edit functionality */
    .sub_form_name_edit {
        float: right;
        font-weight: bold;
        font-size: 16px;
    }

    .sec_f_name_val {
        width: 60%;
    }

    .sub_form_name_edit:hover {
        cursor: pointer;
    }

    .fa-close {
        font-size: 21px;
        color: white !important;
        line-height: 26px;
        border-radius: 100%;
        background: red;
        width: 25px;
    }

    .fa-check {
        font-size: 21px;
        color: white !important;
        line-height: 26px;
        border-radius: 100%;
        background: #1f73bc;
        width: 25px;
    }

    .f_name_val {
        float: left;
        line-height: 28px;
        font-weight: 900;
        font-size: 13px;
    }
    .checked_user{
        position: absolute;
        transform: scale(1.2, 1.2);
        margin-top: 0px;
    }
    .fm_select_all_user{
        margin-top: -22px;
        margin-left: 48px;
    }
</style>
<form action="<?= site_url('admin/formviaform/assigned-users/store'); ?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
        

        <div class="form-group m-form__group">
            <label class="form-label">Users</label>
            <div class="fm_select_all_user"><input type="checkbox" class="checked_user">&nbsp; <span style="position: absolute;margin-top:-4px;margin-left: 16px;">Select All User</span></div>
            <select class="form-control m-select2 assigned_users_list" id="assigned_users_list" name="assigned_users_list[]" multiple style="width: 100%;">
                <!-- <option value=""></option> -->
                <?php
                foreach ($userList as $key => $value) {  // Change $user_list to $userList
                    $selected = (is_array($active_users) && in_array($value->user_id, $active_users)) ? "selected" : "";
                ?>
                    <option value="<?= $value->user_id; ?>" <?= $selected; ?>><?= $value->name; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-12 group-btn mt-5">
            <button type="Submit" class="btn btn-success">Add Users</button>
        </div>
    
</form>

<script type="text/javascript">
    $('#assigned_users_list').select2({
        //dropdownParent: $('#users_mainform_model'),
        width: 'resolve'
    });

    // Store the pre-selected options on page load
    var preSelectedUsers = [];
    $('.assigned_users_list option:selected').each(function(){
        preSelectedUsers.push($(this).val());
    });
    // Handle "Select All" checkbox
    $(document).on('click', '.checked_user', function(){ 
        if($(this).prop('checked') == true){ 
            // Select all options (including pre-selected)
            $('.assigned_users_list option').prop("selected", true);
            $('.assigned_users_list').trigger("change"); 
        } else {
            // Deselect only the non-preselected options
            $('.assigned_users_list option').each(function(){
                if($.inArray($(this).val(), preSelectedUsers) == -1){ 
                    $(this).prop("selected", false); 
                }
            });
            $('.assigned_users_list').trigger("change"); 
        } 
    });

    // Handle the removal of an individual option via Select2
    $(document).on('click', '.select2-selection__choice__remove', function(){ 
        $('.checked_user').prop('checked', false);
    }); 
</script>