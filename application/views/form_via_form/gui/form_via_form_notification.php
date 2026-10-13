<style type="text/css">
    #sample_22 tbody td{
        max-width: 750px !important; 
        min-width: 250px !important;
        white-space: normal;
    }
    #sample_22 thead th{
        max-width: 750px !important; 
        min-width: 250px !important;
        white-space: normal;
    }
    #sample_22 > thead {
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
    #sample_22 tbody td{
        max-width: 150px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #sample_22 thead th{
        max-width: 150px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
</style>
<form action="<?=site_url('admin/form_via_form/FormViaFormGuiController/updateNotificationUser');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <?= formviaform_view_controls_query_hidden_fields($this->input->get('screen'), $this->input->get('reference_form_id')); ?>
    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
    <label>
        <strong>Form :</strong> <?=$form_data->fvf_main_form_name ?? '';?>
    </label>
    <div class="row">
        <div class="col-md-12">
            <select class="form-control m-input m-select2" name="users[]" id="users" multiple style="width:100%;" >

                <?php if(!empty($user_list)) : ?>
                    <?php foreach ($user_list as $key => $value) {
                        ?>
                        <option value="<?=$value->user_id;?>" <?=(is_array($active_users) && in_array($value->user_id,$active_users) ? 'selected' : '');?> ><?=$value->username;?></option>
                    <?php } ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="col-md-12  group-btn" style="text-align: right;margin-top: 15px;">
            <button type="Submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>
<script type="text/javascript">
    $("#users").select2({
        placeholder:"Select Users",
        //dropdownParent: $("#consumption_model")
    });
</script>