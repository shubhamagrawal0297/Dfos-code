<style type="text/css">
.select2-dropdown {
    z-index:99999;
}
</style>
<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/company/CompanyController/cronUserUpdate');?>" enctype="multipart/form-data">
    
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="company_id" value="<?=$company_id;?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <label for="example-text-input" class="form-label">Users</label>
                <select class="form-control" name="cron_users[]" id="cron_user" multiple style="width:100%;" >
                    <?php if(!empty($user_list)) : ?>
                    <?php if(!empty($company_data) && !empty($company_data->cron_active_users)){
                        $active_users = explode(",",$company_data->cron_active_users);
                    }else{
                        $active_users = array();
                    } ?>
                    <?php foreach ($user_list as $key => $value): ?>
                        <option value="<?=$value->user_id;?>" <?=!empty($active_users) && in_array($value->user_id,$active_users) ? 'selected' : '';?> ><?=$value->firstname.' '.$value->lastname;?></option>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </select>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#cron_user').select2({placeholder:"Select Users",});
    // $("#cron_user").select2({placeholder:'Select Users'});
</script>