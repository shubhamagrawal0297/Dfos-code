<?php //@maulik@04102024 - ##editoption
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug"=>'workflow_list',
    "access_level_slug"=>'workflow_list_edit'
));
?><!-- @maulik@04102024 - end##editoption -->
<style type="text/css">
    #sub_form tbody td {
        max-width: 550px !important;
        min-width: 250px !important;
        white-space: normal;
    }

    #sub_form thead tr th {
        max-width: 550px !important;
        min-width: 250px !important;
        white-space: normal;
        border: 1px solid #ddd;
    }

    #secondary_form tbody td#idAction, #secondary_form thead tr th#idAction{
        max-width: 20px !important;
        min-width: 20px !important;
        white-space: normal;
        border: 1px solid #ddd;
    }

    #secondary_form tbody td#nameCol, #secondary_form thead tr th#nameCol{
        max-width: 100px !important;
        min-width: 100px !important;
        white-space: normal;
        border: 1px solid #ddd;
    }


    #sub_form tbody td {
        max-width: 100px !important;
        min-width: 100px !important;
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
    .sub_form_name_edit{float:right;font-weight: bold;font-size: 16px;}
    .sec_f_name_val{width: 60%;}
    .sub_form_name_edit:hover{cursor: pointer;}
    .fa-close{
        font-size: 21px;
        color: white !important;
        line-height: 26px;
        border-radius: 100%;
        background: red;
        width: 25px;
    }
    .fa-check{
        font-size: 21px;
        color: white !important;
        line-height: 26px;
        border-radius: 100%;
        background: #1f73bc;
        width: 25px;
    }
    .f_name_val{
        float: left;
        line-height: 28px;
        font-weight: 900;
        font-size: 13px;
    } 
    div#secondary_form_filter{
        float: right !important;
    }
    div#secondary_form_filter label > input{
        border: 1px solid #aaa !important;
        border-radius: 3px !important;
        padding: 5px !important;
        background-color: transparent !important;
        margin-left: 3px !important;
    }
</style>
<form action="<?= site_url('admin/form_via_form/FormViaFormGuiController/subformStatusAction'); ?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <!-- SUB FORM POPUP -->
    <?php
    if ($flag == 'sub_form') {
    ?>
        <table class="table" id="sub_form">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($sub_forms as $key => $value_sub) {
                ?>
                    <tr>
                        <td>
                            <a href="<?= site_url(); ?>admin/formviaform/sub/field/create/new/<?= $value_sub->fvf_sub_form_id; ?>" class="mb-2"><?= $value_sub->fvf_sub_form_name; ?></a>
                        </td>
                        <td>
                            <input data-switch="true" name="status[]" class="subform_enabledisable make-switch" rel="<?= $value_sub->fvf_sub_form_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if ($value_sub->fvf_sub_form_status == 0) { ?> checked="checked" <?php } ?> data-on-color="brand">
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    <?php
    } else if ($flag == 'secondary_form') {
    ?>
        <!-- SECONDARY FORM POPUP -->
        <table class="table" id="secondary_form">
            <thead>
                <tr>
                    <th id="idAction">Id</th>
                    <th id="nameCol">Name</th>
                    <th id="idAction">Action</th>
                    <!-- <th>Add User</th> @maulik@21102024 - ##workflowassignusers -->
                </tr>
            </thead>
            <!-- @pravesh @10052024 @rename of secondary form name edit functionality  -->
            <tbody> 
                <?php
                foreach ($secondary_forms as $key => $value_sec) {
                ?>
                    <tr>
                        <td id="idAction">
                            <?= $value_sec->fvf_main_form_id; ?>
                        </td>
                        <td id="nameCol">
                            <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $value_sec->fvf_main_form_id; ?>" class="mb-2 sec_form_name<?=  $value_sec->fvf_main_form_id; ?>"><?= $value_sec->fvf_main_form_name; ?></a>
                            <span class="sub_form_name_input<?= $value_sec->fvf_main_form_id; ?>"></span> 
                            <?php if($isEditIconAvailable) : ?><!-- @maulik@04102024 - ##editoption -->
                                <img class="sub_form_name_edit seceditIconval<?= $value_sec->fvf_main_form_id; ?>" data-id="<?= $value_sec->fvf_main_form_id; ?>" data-name="<?= $value_sec->fvf_main_form_name; ?>" src="<?=site_url();?>assets/image_used/model-edit.svg" alt="Edit">
                                <!-- <i class="fa sub_form_name_edit seceditIconval<?= $value_sec->fvf_main_form_id; ?>" data-id="<?= $value_sec->fvf_main_form_id; ?>" data-name="<?= $value_sec->fvf_main_form_name; ?>">&#xf044;</i> -->
                            </div><br/>
                            <?php endif; ?><!-- @maulik@04102024 - end##editoption -->
                            <span class="secaddbuttons<?= $value_sec->fvf_main_form_id; ?>" style="float:right;"></span>
                        </td>
                        <td id="idAction">
                            <!-- <input class="secondary_form_enabledisable make-switch" name="status[]" rel="<?= $value_sec->fvf_main_form_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if ($value_sec->fvf_main_form_status == 0) { ?> checked="checked" <?php } ?> data-on-color="brand"> -->

                            <span class="m-switch m-switch--outline m-switch--warning">
                                <label>
                                    <input type="checkbox" class="user_notification_email" name="status[]" rel="<?= $value_sec->fvf_main_form_id; ?>" <?=($value_sec->fvf_main_form_status == 0 ? 'checked' : '');?> >
                                    <span></span>
                                </label>
                            </span>

                        </td>
                        <!-- @maulik@21102024 - ##workflowassignusers -->
                        <!-- <td>
                            <a href="javascript:void(0)" class="btn btn-primary users_secondaryform_model" rel="<?= $value_sec->fvf_main_form_id; ?>" title = "Add Users">Add User</a>
                        </td> -->
                        <!-- end -->
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    <?php
    }
    ?>
</form>

<script type="text/javascript">
// @pravesh @10052024 @rename of secondary form name edit functionality
    $(document).on('click', '.sub_form_name_edit', function(){ 
        var _sub_f_id = $(this).data('id');
        var _sub_f_name = $(this).data('name');
        $('.sec_form_name'+_sub_f_id).html('');
        $('.sub_form_name_input'+_sub_f_id).html('<input type="text" class="sec_f_name_val" id="sec_f_name_val'+_sub_f_id+'" value="'+_sub_f_name+'">');
        $(".secaddbuttons"+_sub_f_id).html('<div class="btn-group" role="group" aria-label="..."><button type="button" class="btn sec_continue btn-default" data-id="'+_sub_f_id+'"><i class="fa fa-check"></i></button><button type="button" class="btn sec_cancel btn-default" data-id="'+_sub_f_id+'"><i class="fa fa-close"></i></button></div>');
        let name = document.getElementById("sec_f_name_val"+_sub_f_id);
        name.focus();
        name.setSelectionRange(name.value.length, name.value.length);
    });
    $(document).on('click', '.sec_continue',function(){
        var _sub_f_id = $(this).data('id');
        var newfname = $('#sec_f_name_val'+_sub_f_id).val();  
        if(newfname !== ''){
            $.ajax({
                type: 'get',
                url: site_url + 'admin/formviaform/gui/update-sec-form-name',
                data: {
                    fn_id: _sub_f_id,
                    new_form_name: newfname
                },
                success: function(response) { 
                    $('.sec_form_name'+_sub_f_id).html(newfname);
                    $('.seceditIconval'+_sub_f_id).data('name',newfname); 
                    $(".sub_form_name_input"+_sub_f_id).html('');
                    $(".secaddbuttons"+_sub_f_id).html('');
                },
            });
        }else{
            alert('Failed to update');
            $('.sub_form_name_input'+_sub_f_id).html('');
            var oldsecfname = $('.seceditIconval'+_sub_f_id).data('name'); 
            $('.sec_form_name'+_sub_f_id).html(oldsecfname);
            $(".secaddbuttons"+_sub_f_id).html('');
        } 
    });
    $(document).on('click', '.sec_cancel',function(){
        var _sub_f_id = $(this).data('id');
        $('.sub_form_name_input'+_sub_f_id).html('');
        var oldsecfname = $('.seceditIconval'+_sub_f_id).data('name'); 
        $('.sec_form_name'+_sub_f_id).html(oldsecfname);
        $(".secaddbuttons"+_sub_f_id).html('');
    });

    $('#sub_form').on('switchChange.bootstrapSwitch', '.subform_enabledisable', function(e, state) {
        var status = e.target.checked;
        var fvf_sub_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/subformStatusAction',
            data: {
                status: status,
                id: fvf_sub_form_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                // location.reload();
            }
        });
    });

    $(document).on('change', '.user_notification_email', function(e) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var fvf_main_form_id = $this.attr("rel");
        var status = e.target.checked;
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/secondaryformStatusAction',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                // location.reload();
            }
        });
    });
    
    $('#secondary_form').on('switchChange.bootstrapSwitch', '.secondary_form_enabledisable', function(e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/secondaryformStatusAction',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                // location.reload();
            }
        });
    });

    $("#sub_form").dataTable({
        pageLength: 10,
        "bDestroy": true
    });
    
    // $("#secondary_form").dataTable({
    //     pageLength: 10,
    //     "bDestroy": true,
    //     "drawCallback": function(settings) {
    //         // $(".secondary_form_enabledisable").bootstrapSwitch();
    //     },
    // });

    var table = $('#secondary_form').DataTable({
        pageLength: 10,
        "bDestroy": true,
        dom: '<"top"f>t<"bottom d-flex justify-content-between"lip><"clear">'
    });

    // Hide the label but keep the input
    $('#secondary_form_filter label').contents().filter(function() {
        return this.nodeType === 3; // Text node
    }).remove();

    // Set placeholder
    $('#secondary_form_filter input[type="search"]').attr('placeholder', 'Search...');

</script>

<!-- @maulik@21102024 - ##workflowassignusers -->
<!-- <script type="text/javascript">
    $(document).on("click", '.users_secondaryform_model', function(){
        var fvf_main_form_id = $(this).attr("rel");
        if (fvf_main_form_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiNewController/getFormAssignedUsers',
                data: {
                    fvf_main_form_id: fvf_main_form_id,
                },
                success: function(response) {
                    $(".users_mainform_model_div").html(response);
                    $('#users_mainform_model').modal('toggle');
                    $('#secondary_form_model').modal('hide');
                },
            });
        }
    });
</script> -->
<!-- end -->

<!-- @maulik@04112024 - ##prevent special characters in secondary form name -->
<script type="text/javascript">
    $(document).on('keypress', '.sec_f_name_val', function(e) {
        var regex = new RegExp("^[a-zA-Z0-9- ]+$");
        var key = String.fromCharCode(e.which);

        if (!regex.test(key)) {
            e.preventDefault(); // Prevent input if it doesn't match the allowed characters
        }
    });
</script>
<!-- end -->