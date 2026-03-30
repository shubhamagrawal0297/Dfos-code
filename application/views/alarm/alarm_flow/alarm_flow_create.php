<?php $this->load->view("layout/header_flow"); ?>

<link href='<?=site_url();?>assets/flowy-master/demo/styles.css' rel='stylesheet' type='text/css'>
<link href='<?=site_url();?>assets/flowy-master/demo/flowy.min.css' rel='stylesheet' type='text/css'>
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

<style type="text/css">
    .modal {
       display: none; 
       position: fixed;
       z-index: 1;
       left: 0;
       top: 0;
       width: 100%;
       height: 100%;
       overflow: auto; 
       background-color: rgb(0,0,0);
       background-color: rgba(0,0,0,0.4); 
   }
   .modal-content {
       background-color: #fefefe;
       margin: 15% auto;
       padding: 20px;
       border: 1px solid #888;
       width: 30%;
       margin-left: 40%;
   }
   .close {
       color: #aaa;
       float: right;
       font-size: 28px;
       font-weight: bold;
   }
   .close:hover,
   .close:focus {
       color: black;
       text-decoration: none;
       cursor: pointer;
   }

   .icon-drag{
        width: 30px;
   }
   #error_messages{
    color: red;
    font-size: 16px;
    margin-bottom: 15px;
   }
</style>

    <div class="m-content" style="width: 100%;display: block;">
        <div id="leftcard">
            <div>
              <!-- <a href="<?=site_url();?>admin/alarm/flow/list" class="btn btn-default mt-2">Back</a> -->
              <a href="<?=site_url();?>admin/process/flow/view" class="btn btn-default mt-2">Back</a>
              <?php if(!$alarmdata):?>
              <button class="btn btn-default mt-2" id="removeblockid">Reset</button>
              <?php endif;?>
            </div>

            <div id="error_messages"></div>
            
            <?php $this->load->view("layout/flash_messages"); ?>
            <form id="createFlow" action="<?= site_url()?>admin/alarm/flow/store" method="post" />
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="alarm_workflow_thumb" id="alarm_workflow_thumb" value="">
                <input type="hidden" name="flowdata" id="flowdata" value="">
                <input type="hidden" name="alarm_id" value="<?=isset($alarm_id) ? $alarm_id : '';?>">
                <input type="hidden" name="alarm_name" value="<?= $alarmdata ? $alarmdata->alarm_name : "";?>">
                <input type="hidden" name="module_id" value="<?= $module_id?>">
                <input type="hidden" name="alarm_users[]" id="users" value="<?=$alarmdata ? $alarmdata->alarm_users : '';?>">
                <input type="hidden" name="alarm_approvers[]" id="approvers" value="<?=$alarmdata ? $alarmdata->approver_users : '';?>">
                <input type="hidden" name="resource_id" id="location_id_input" value="<?=$alarmdata ? $alarmdata->resource_id : "";?>">
                <input type="hidden" name="parameter_id" id="parameter_id_input" value="<?=$alarmdata ? $alarmdata->parameter_id : "";?>">
                <button type="submit" class="btn btn-primary">Commit</button>
            </form>
            <div id="subnav">
                <div id="triggers" class="navactive side">Alarm</div>
            </div>
            <div id="blocklist">
                <div class="blockelem create-flowy noselect" id="1-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="1">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/alarm.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">New Alarm</p>
                            <p class="blockdesc">Create alarm to notify user.</p>
                        </div>
                    </div>
                </div>
                <div class="blockelem create-flowy noselect" id="2-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="2">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/action.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Action</p>
                            <p class="blockdesc">Assign User</p>
                        </div>
                    </div>
                </div>
                <div class="blockelem create-flowy noselect" id="3-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="3">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/resource.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Resources</p>
                            <p class="blockdesc">Assign Resource.</p>
                        </div>
                    </div>
                </div>
                <div class="blockelem create-flowy noselect" id="4-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="4">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/image_used/validation.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Approvers</p>
                            <p class="blockdesc">Assign Approvers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="canvas">
        </div>

        <!-- models -->
        <div id="alarmModel" class="modal">
           <div class="modal-content">
              <span class="close">&times;</span>
              <hr/>
              <div class="">
                <label class="form-label">Alarm Name</label>
                <input type="text" name="alarm_name_popup" value="<?=$alarmdata ? $alarmdata->alarm_name : ""?>" class="form-control" />
                <input type="button" name="btn" value="Add" class="btn btn-primary addAlarm" style="margin-top: 15px;" />
              </div>
           </div>
        </div>
        <div id="users_model" class="modal">
            <div class="modal-content">
              <span class="close">&times;</span>
              <hr/>
              <div class="model-body">
                <div class="form-group m-form__group">
                    <label class="form-label">User</label>
                    <select class="form-control m-select2" id="alarm_users" name="alarm_users[]" multiple style="width: 100%;" >
                        <?php
                            foreach ($user_list as $key => $value) {
                                if($alarmdata && $alarmdata->alarm_users && in_array($value->user_id, explode(',', $alarmdata->alarm_users))) {
                                    $selected = "selected";
                                }else{
                                    $selected = "";
                                }
                        ?>
                        <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                        <?php } ?>
                    </select>
                </div>
                <input type="button" name="btn" value="Add" class="btn btn-primary addUser" style="margin-top: 15px;" />
              </div>
           </div>
        </div>
        <div id="resource_model" class="modal">
            <div class="modal-content">
              <span class="close">&times;</span>
              <hr/>
              <div class="model-body">
                <div class="form-group m-form__group">
                    <label class="form-label"><?=$dylabels->resource_label;?></label>
                    <select class="form-control m-select2" id="location_id" name="resource_id" required style="width: 100%;" >
                        <option value="">---Select <?=$dylabels->resource_label;?>---</option>
                        <?php
                            foreach ($resource_list as $key => $value) {
                        ?>
                            <option value="<?=$value->location_id;?>" <?=$alarmdata && $alarmdata->resource_id == $value->location_id ? "selected" : "";?>><?=$value->location_name;?></option>
                        <?php
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group m-form__group">
                    <label class="form-label">Parameter</label>
                    <select class="form-control m-select2" id="parameter_id" name="parameter_id" required="" style="width: 100%;" >
                        <option value="">---Select Parameter---</option>
                    </select>
                </div>
                <input type="button" name="btn" value="Add" class="btn btn-primary addResource" style="margin-top: 15px;" />
              </div>
            </div>
        </div>
        <div id="approver_model" class="modal">
           <div class="modal-content">
              <span class="close">&times;</span>
              <hr/>
              <div class="model-body">
                <div class="form-group m-form__group">
                    <label class="form-label">Approvers</label>
                    <select class="form-control m-select2" id="checksheet_approvers" name="checksheet_approvers[]" multiple style="width: 100%;" >
                        <option value="">---Select Approvers---</option>
                        <?php
                            foreach ($user_list as $key => $value) {
                                if($alarmdata && $alarmdata->approver_users && in_array($value->user_id, explode(',', $alarmdata->approver_users))) {
                                    $selected = "selected";
                                }else{
                                    $selected = "";
                                }
                                if($value->user_type == "Approver"):
                        ?>
                        <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                        <?php 
                              endif;
                            } 
                        ?>
                    </select>
                </div>
                <input type="button" name="btn" value="Add" class="btn btn-primary addApprovers" style="margin-top: 15px;" />
              </div>
           </div>
        </div>

        <!-- end -->
    </div>

</div>
</div>

</body>
</html>

<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>

<script type="text/javascript">
    var timeout = 3000; // in miliseconds (3*1000)
    $('.alert-success').delay(timeout).fadeOut(300);
    $('.alert-danger').delay(timeout).fadeOut(300);
    $('.alert_msg_ajax').delay(timeout).fadeOut(300);

    $(document).ajaxStop(function () {
      $("#loading_ajax").hide();
    });

    $(document).ajaxStart(function () {
      $("#loading_ajax").show();
    });
</script>

<script type="text/javascript">
    var site_url = "<?=site_url();?>";
    var imageicon_url = "<?=site_url();?>assets/flowy-master/demo/";
    var alarm_id = "<?=$alarmdata ? $alarmdata->alarm_id : '';?>";
</script>

<script src="<?=site_url();?>assets/flowy-master/demo/flowy.min.js"></script>
<?php $this->load->view("alarm/alarm_flow/alarm_flow_js",array("alarmdata"=>$alarmdata)); ?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#alarm_users').select2({
        placeholder:"Select User"
    });
    $('#parameter_id').select2({
        placeholder:"Select Paramter"
    });
    $('#location_id').select2({
        placeholder:"Select Resource"
    });
    $('#checksheet_approvers').select2({
        placeholder:"Select Approver"
    });
</script>

<script type="text/javascript">
    $(document).on('click', '.AlarmPopup', function(){
        $('#alarmModel').show();
    });
    $(document).on('click','.AlarmUserPopup',function(){
        $('#users_model').show();
    });
    $(document).on('click','.ResourcePopup',function(){
        $('#resource_model').show();
    });
    $(document).on('click','.ApproverPopup',function(){
      $("#approver_model").show();
    });
    $(document).on('click', '.close', function(){
        $('#alarmModel').hide();
        $('#users_model').hide();
        $('#resource_model').hide();
        $('#approver_model').hide();
    });

    $(document).on('click', '.addAlarm', function(){
        var alarm_name = $('[name="alarm_name_popup"]').val();
        $('[name="alarm_name"]').val(alarm_name);
        $('#alarmModel').hide();
    });
    $(document).on('click', '.addUser',function(){
        var alarm_users = $("#alarm_users").val();
        $('[name="alarm_users[]"]').val(alarm_users);
        $('#users_model').hide();
    });
    $(document).on('click', '.addResource',function(){
        var location_id = $("#location_id").val();
        $('[name="resource_id"]').val(location_id);

        var parameter_id = $("#parameter_id").val();
        $('[name="parameter_id"]').val(parameter_id);

        if(location_id && parameter_id){
            $('#resource_model').hide();
        }else{
            alert("Please select all fields");
        }
    });
    $(document).on('click', '.addApprovers',function(){
      var approver_ids = $("#checksheet_approvers").val();
      $('[name="alarm_approvers[]"]').val(approver_ids);
      $('#approver_model').hide();
    });
</script>

<script type="text/javascript">
    var site_url = "<?=site_url();?>";
    var parameter_id = "<?=$alarmdata ? $alarmdata->parameter_id : '';?>";
    $("#location_id").on("change",function(e){
        var resource_id = $(this).val();
        if(resource_id){
            getParameterList(resource_id);
        }
    }).trigger("change");
   
   function getParameterList(resource_id)
   {
    $.ajax({
        url : site_url+"admin/alarms/alarm/AlarmController/getParametersFromResource",
        type : 'GET',
        timeout: 20000,
        cache: false,
        data : {resource_id:resource_id},
        success : function(data) { 
            $('#parameter_id').find('option').remove(); 
            if(data){
                var data = JSON.parse(data);
                $.each(data, function(key, value) {   
                     $('#parameter_id').append($("<option></option>").attr("value",value.tag_id).text(value.tag_type));
                });
                /* edit code */
                if(typeof parameter_id !='undefined'){
                    $('#parameter_id option[value="'+parameter_id+'"]').attr("selected","selected");
                }
                /* end */
            }
        },
        error : function(request,error){
            $("#loading_ajax").hide();
            return;
        }
    });
   }
</script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.js"></script>

<script type="text/javascript">
   $("form").on('submit', function(e) {
        e.preventDefault(); // prevent form submission
        console.log('Submit Prevented...');
        if($("#users").val() == ''){
            $("#error_messages").text("Users field is required!");
            e.preventDefault();
            return false;
        }
        if($("#parameter_id_input").val() == ''){
            $("#error_messages").text("Parameter field is required!");
            e.preventDefault();
            return false;
        }
        // do stuf, i.e.
        html2canvas($('#canvas'), {
           onrendered : function(canvas) {
               var img = canvas.toDataURL("image/png");
               $('#alarm_workflow_thumb').val(img);
               $("#error_messages").text("");
               var flowdata = JSON.stringify(flowy.output());
               $('#flowdata').val(flowdata);
               var csrf_token = '<?=$this->security->get_csrf_hash();?>';
               var formdata = $('form').serialize();
               formdata += '&csrf_token='+csrf_token;
               var url = $("#createFlow").attr("action");
               $.ajax({
                   type : 'post',
                   url  :   url,
                   data : formdata,
                   success : function(data){
                       window.location.href = data;
                   }
               });
           }
       });
   });
</script>