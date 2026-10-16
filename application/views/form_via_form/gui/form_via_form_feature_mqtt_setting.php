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
    .add_feature{
        padding-bottom: 18px;
    }
</style>
<form action="<?=site_url('admin/form_via_form/FormViaFormGuiController/updateMqttSetting');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <?= formviaform_view_controls_query_hidden_fields($this->input->get('screen'), $this->input->get('reference_form_id')); ?>
    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
    <label>
        <strong>Form Name :</strong> <?=ucfirst($form_data->fvf_main_form_name ?? '');?>
    </label>
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-10 add_feature">
                   <label>Server IP Address: </label>
                        <input type="textbox" class="form-control" id="ip_address" name="ip_address" value="<?=$mqtt_setting->ip_address;?>" required>
           </div>
           <div class="col-md-10 add_feature">
                   <label>Username: </label>
                        <input type="textbox" class="form-control" id="mqtt_username" name="mqtt_username" value="<?=$mqtt_setting->mqtt_username;?>" required>
           </div>
           <div class="col-md-10 add_feature">
                   <label>Password: </label>
                        <input type="textbox" class="form-control" id="mqtt_password" name="mqtt_password" value="<?=$mqtt_setting->mqtt_password;?>" required>
           </div>
           <div class="col-md-10 add_feature">
                   <label>Topic: </label>
                        <input type="textbox" class="form-control" id="mqtt_topic"  name="mqtt_topic" value="<?=$mqtt_setting->mqtt_topic;?>" required>
           </div>
           <div class="col-md-10 add_feature">
                   <label>Payload: </label>
                        <input type="textbox" class="form-control" id="mqtt_payload" name="mqtt_payload" value="<?=$mqtt_setting->mqtt_payload;?>" required>
           </div>
           <div class="col-md-10 add_feature">
           <label class="form-label " style="margin-right:15px;">Is MQTT Enable : </label>
                  <div class="custom-control custom-checkbox pl-0">
                      <input type="checkbox" name="is_mqtt_enable" class="custom-control-input " id="is_mqtt_enable" <?=($mqtt_setting->is_mqtt_enable == '1' ? 'checked' : '');?> style="opacity: 1;z-index: 100; margin-top: 8px;" >
                  </div>
           </div>
        </div>


        <div class="col-md-12  group-btn" style="text-align: right;margin-top: 15px;">
            <button type="Submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>
<script type="text/javascript">
    $("#ip_address").select2({
        placeholder:"IP Address"
    });
     $("#mqtt_username").select2({
        placeholder:"Mqtt Username"
    });
</script>