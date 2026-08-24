<style type="text/css">
    /* .select2-dropdown{
        z-index: 1050 !important;
    } */
    .select2-container {
        z-index: 9999 !important; /* Ensure Select2 has a high z-index */
    }

</style>
<form action="<?=site_url();?>admin/audit/ChecksheetController/mapClosureFormStore" method="post" id="editAnsForm">
    
    <input type="hidden" name="alarm_id" id="alarm_id" value="<?=$alarm_data->alarm_id;?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label">Modules</label>
                    <select class="form-control module_select" name="closure_module_id" style="width:100%;" multiple >
                        <option value=""></option>
                        <?php foreach($modules as $module) :?>
                            <option value="<?=$module->module_id;?>" <?=$alarm_data->closure_module_id == $module->module_id ? 'selected' : '';?>><?=$module->module_name;?></option>
                        <?php endforeach;?>
                    </select>
                </div>
                <div class="form-group m-form__group">
                    <label class="form-label">Form</label>
                    <select class="form-control form_select " name="closure_form_id" style="width:100%;">
                        
                    </select>
                </div>
            </div>

        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                
                <div class="col-12">
                <?php if($alarm_data->closure_form_id):?>
                    <a href="<?=site_url();?>admin/audit/ChecksheetController/deleteClosureForm?alarm_id=<?=$alarm_data->alarm_id;?>" class="btn btn-danger stopped-color" style="color:#E72B2B !important; border-color: #FDEAE9 !important;" >Remove Form</a>
                <?php endif;?>
                    <button type="Submit" class="btn btn-success remarkSubmissionbtn">
                        Update
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script type="text/javascript">

    $(document).ready(function() {
        $(".module_select").select2({
            placeholder: "Select Modules",
            // allowClear: true,
            maximumSelectionLength: 1 // Limit to 3 selections
        });

        $(".module_select").on("select2:clearing", function(e) {
            // Reset or clear any other specific actions here if needed
            console.log('Select2 value cleared');
        });
    });

</script>

<script type="text/javascript">

    var closure_form_id = "<?=$alarm_data->closure_form_id;?>";

    $(document).on('change','.module_select',function(e){
        var module_id = $(this).val();
        fnGetForms(module_id)
    });

    if(closure_form_id){
        fnGetForms("<?=$alarm_data->closure_module_id;?>");
    }

    function fnGetForms(module_id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/audit/ChecksheetController/mapClosureFormsList",
            data : {module_id:module_id},
            success: function (data){
                $(".form_select").empty();
                if(!data){
                    return;
                }
                var forms = $.parseJSON(data);
                $.each(forms, function(key, value) {

                    var selected = "";
                    if(closure_form_id && closure_form_id == value.fvf_main_form_id){
                        selected = "selected";
                    }

                    $(".form_select").append($('<option '+selected+'>').val(value.fvf_main_form_id).text(value.fvf_main_form_name));
                });
            }
        }); 
    }
</script>