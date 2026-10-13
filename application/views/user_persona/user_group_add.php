
<!-- 
    Created By: Maulik Moradiya@16-08-2024
    Use: To add user groups 
-->


<?php 
// error_reporting(1);
//ini_set('display_errors', 1); 
?>
<style type="text/css">
    .select2-dropdown {z-index: 1050 !important;}
    /* @pravesh @17052024 for change password and login checkbox */
    .form-check-input{margin-top: 3px;margin-left: -186px;}
    ._checkbox_span{margin-left: 20px;}
    .row_margin10{margin-top: 10px;}
</style>

<div id="validationMessageContainer" class="col-md-12"></div>

<form class="m-form m-form--fit" method="post" action="<?= site_url(); ?>admin/user-persona/group/insert" id="userGroupInsert" novalidate>
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" id="user_group_id" name="user_group_id" value="<?= $user_data->id ?? ''; ?>">
    <input type="hidden" name="user_qrcode" value="<?= $user_data->user_qrcode ?? ''; ?>">
    <!-- #vipin@12Apr2023 -->
    <input type="hidden" name="user_type" value="<?= $user_data->user_type ?? ''; ?>">
    <input type="hidden" name="user_role" value="<?= $user_data->user_role ?? ''; ?>">
    <!-- end -->
    <div class="m-portlet__body">
        <div class="row userCreate">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">
                        Group Name <span id="alert">*</span>
                    </label>
                    <!-- add onkeypress #vipin@10Apr2023 -->
                    <!-- <input class="form-control m-input" type="text" id="group_name" value="<?= $user_data->firstname ?? ''; ?>" name="group_name" required="" placeholder="Group Name *" onkeypress="return (event.charCode > 64 && 
                        event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)" title="First Name"> -->
                        <input class="form-control m-input" type="text" id="name" value="<?= $user_data->name ?? ''; ?>" name="name" required placeholder="Group Name *" onkeypress="return (event.charCode > 64 && 
                        event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode == 32) || (event.charCode >= 48 && event.charCode <= 57)" title="Group Name">
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-success">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script src="<?= site_url(); ?>assets/js/validator/validation.js?<?= time(); ?>" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script type="text/javascript">
    $(".user_select").select2({
        placeholder: "Select Users"
    });
</script>

<!-- @maulik@20092024 - replace swal with Swal.fire -->
<script type="text/javascript">
    $("#userGroupInsert").submit(function(e) {
        e.preventDefault();
        if (!$(this).valid()) {
            return;
        }
        if ($(this).valid()) {
            $.ajax({
                type: 'post',
                url: $(this).attr('action'),
                data: $(this).serialize(),
                dataType: 'json', // Ensure the response is treated as JSON
                success: function(response) {
                    console.log(response);
                    if (response.success) { // Check against boolean true
                        Swal.fire("Success!", response.message, "success").then(function() {
                            location.reload();
                        });
                        $('#userGroupAddEditView').modal('toggle');
                    } else {
                        Swal.fire("Error!", response.message, "error");
                    }
                },
                error: function() {
                    Swal.fire("Error!", "An unexpected error occurred.", "error");
                }
            });
        }
    });
</script>