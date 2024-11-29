<style type="text/css">
    .select2-dropdown{
        z-index: 1050 !important;
    }
</style>
<form action="<?=site_url();?>admin/audit/ChecksheetController/mapClosureFormStore" method="post" id="editAnsForm">
    
    <input type="hidden" name="alarm_id" id="alarm_id" value="<?=$alarm_data->alarm_id;?>">

    <input type="hidden" name="csrf_token" id="csrf_token_id" value="<?=$this->security->get_csrf_hash();?>" />
    
    <div class="row">
        <div class="col-md-12">

            <?php if($alarm_data->closure_form_id):?>
                <div style="text-align:right;">
                    <a href="<?=site_url();?>admin/audit/ChecksheetController/deleteClosureForm?alarm_id=<?=$alarm_data->alarm_id;?>" class="btn btn-danger">Remove Form</a>
                </div>
            <?php endif;?>

            <div class="form-group m-form__group">
                <label class="form-label">Modules</label>
                <select class="form-control module_select m-bootstrap-select m_selectpicker" name="closure_module_id" style="width:100%;" data-live-search="true" >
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

    <div class="row">
        <div class="col-12">
            <button type="Submit" class="btn btn-success">Update</button>
        </div>
    </div>
</form>
<script type="text/javascript">

    //== Class definition
    var BootstrapSelect = function () {
        
        //== Private functions
        var demos = function () {
            // minimum setup
            $('.module_select').selectpicker();
        }

        return {
            // public functions
            init: function() {
                demos(); 
            }
        };
    }();

    jQuery(document).ready(function() {    
        BootstrapSelect.init();
    });

    // $(".module_select").select2({
        // placeholder:"Select Module",
        // allowClear: true
    // });
    // $(".form_select").select2({
    //     placeholder:"Select Form",
    //     allowClear: true
    // });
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