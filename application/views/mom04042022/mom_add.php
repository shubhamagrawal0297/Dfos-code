<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$dylabels = $this->Sitefunction->getDynamicLables();
$this->load->view("layout/header");
?>
<link href="<?=site_url();?>assets/css/email.multiple.css" rel="stylesheet" type="text/css" />
<style type="text/css">
    .add_plus_div{
        text-align: right;
        margin-right: 28px;
        margin-top: -17px;
    }
    .add_plus_icon{
        font-size: 23px;cursor: pointer;
    }
    .removeIcon{
        font-size: 23px;
        margin-left: 11px;
        cursor: pointer;
    }
    .lastFieldTable{
        width: 85%;
        float: left;
    }
    .multiple_emails-container { 
    border:1px #ebedf2 solid; 
    border-radius: 1px; 
    box-shadow: inset 0 1px 1px rgba(0,0,0,.075); 
    padding:0; margin: 0; cursor:text; width:100%; 
}

.multiple_emails-container input { 

    width:100%; 
    border:0; 
    outline: none; 
    margin-bottom:30px; 
    padding-left: 5px; 
    
}
,,.multiple_emails-container input{
    border: 0 !important;
}

.multiple_emails-container input.multiple_emails-error {    
    box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 6px red !important; 
    outline: thin auto red !important; 
}

.multiple_emails-container ul { 
    list-style-type:none; 
    padding-left: 0; 
}

.multiple_emails-email { 
    margin: 3px 5px 3px 5px; 
    padding: 3px 5px 3px 5px; 
    border:1px #BBD8FB solid;   
    border-radius: 3px; 
    background: #F3F7FD; 
}

.multiple_emails-close { 
    float:left; 
    margin:0 3px;
}
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                MOM ADD
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mom/insert" id="momInsert" enctype="multipart/form-data" novalidate>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <?php if(isset($mom_id)) { ?>
                        <input type="hidden" name="mom_id" value="<?=$mom_id;?>">
                    <?php } ?>
                   <input type="hidden" name="meeting_type" value="Immediate">
                    <div class="m-portlet__body">
                       <div class="row col-md-12">
                            <!-- <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        <?=$dylabels->area_label;?><span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="department_id_id" name="department_id" required>
                                        <option value=""> Select <?=$dylabels->area_label;?> </option>
                                        <?php
                                        foreach ($department_list as $key => $value) {
                                        ?>
                                            <option value="<?=$value->department_id;?>" <?=isset($t_video_id) && $value->department_id == $edit_data->department_id ? 'selected' : '';?>><?=$value->department_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div> -->
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        <?=$dylabels->resource_label;?><span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="locationList" name="location_id[]" multiple required>
                                        <?php if(!empty($location_list)) : ?>
                                            <?php foreach ($location_list as $l_key => $l_row) : ?>
                                                <option value="<?=$l_row->location_id;?>"  ><?=$l_row->location_name;?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                           <!--  <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Sub Resource</label>
                                    <select class="form-control m-select2" id="subResourceList" name="subresource_id[]" multiple>
                                        <option value="">---Select Sub Resource---</option>    
                                    </select>
                                </div>
                            </div> -->
                        </div>
                        <div class="row col-md-12" style="margin-top: 20px;">
                            <div class="col-md-8">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Subject<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($mom_id) ? $edit_data->mom_subject : '';?>"  name="mom_subject" required="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Date<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" id="m_datepicker_1" type="text" value="<?=isset($mom_id) ? $edit_data->mom_date : '';?>"  name="mom_date" required="">
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12" style="margin-top: 20px;">
                            <div class="col-md-8">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Email ID
                                    </label> 
                                    <select class="form-control m-select2" id="mom_person_select" name="mom_person_name[]" multiple>
                                        <?php
                                                        foreach ($user_list as $key1 => $value_user) {
                                                    ?>
                                                        <option value="<?=$value_user->user_id;?>####<?=$value_user->firstname.' '.$value_user->lastname;?>" ><?=$value_user->firstname.' '.$value_user->lastname;?></option>
                                                    <?php
                                                        }
                                                    ?>
                                    </select>   
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Start Time<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input"  id="m_datetimepicker_starttime" type="text" value="<?=isset($mom_id) ? date("h:i A",strtotime($edit_data->mom_start_time)) : date("h:i A");?>"  name="mom_start_time" required="">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        End Time<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" id="m_datetimepicker_endtime" value="<?=isset($mom_id) ? date("h:i A",strtotime($edit_data->mom_end_time)) : date('h:i A', strtotime('+1 hour'));?>"  name="mom_end_time" required="">
                                </div>
                            </div>
                        </div>
                        <div class="form-group m-form__group row" style="margin-top: 10px;"> 
                            <div class="col-md-12">
                                <table class="table table-bordered" id="personVendorTable">
                                    <thead>
                                        <tr>
                                            <th>Vendor/3P (Write email and hit Enter then add other email )</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                            if(isset($edit_data)) { 

                                            $mom_vendor3p = $this->MomModel->getMomPersonsList($edit_data->mom_id,"Vendor_3p");

                                            foreach ($mom_vendor3p as $key => $value) {
                                        ?>
                                        <tr>
                                            <td>
                                                <input class="form-control m-input" type="text" value="<?=$value->person_name;?>"  name="mom_persons_name_third_ven[]">
                                            </td>
                                        </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <?php 
                                                  $randon_no = random_int(10,100);
                                                ?><input type="hidden" value="<?php echo $randon_no; ?>" id="random_mom_id" name="random_mom_id" >
                                                <input class="form-control lastFieldTable m-input" type="text" value=""  name="mom_persons_name_third_ven" id="essai" >
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row col-md-12" style="margin-top: 20px;">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Description
                                    </label>
                                    <textarea placeholder="Enter Description"  name="mom_description" type="text" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Meeting Location<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" name="mom_location" required="">
                                </div>
                            </div>
                        </div>

                        <div class="form-group m-form__group row" style="margin-top: 20px;">
                            <div class="col-md-12" id="ImmediateMeeting">
                                <table class="table table-bordered" id="TaskTableMOM">
                                    <thead>
                                        <tr>
                                            <th style="width: 28%;">Task / Point <span id="alert">*</span></th>
                                            <th style="width: 20%;">Person <span id="alert">*</span></th>
                                            <th >Target Date <span id="alert">*</span></th>
                                            <th style="width: 27%;">File</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="text" name="mom_task_question[]" class="form-control" required>
                                            </td>
                                            <td>
                                                <select class="form-control" name="mom_task_person_name[]"  id="vendorlist" >
                                                    <option value="">--Select Employee--</option>
                                                    <?php
                                                        foreach ($user_list as $key => $value) {
                                                    ?>
                                                        <option value="<?=$value->user_id;?>####<?=$value->firstname.' '.$value->lastname;?>"><?=$value->firstname.' '.$value->lastname;?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        foreach ($vendor_list as $key => $value) {
                                                    ?>
                                                        <option value="<?=$value->user_id;?>####<?=$value->firstname.' '.$value->lastname;?>"><?=$value->firstname.' '.$value->lastname;?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="mom_task_targetdate[]" class="form-control m_datepicker_targetDate" required>
                                            </td>
                                            <td>
                                                <input type="file" name="mom_task_file[]"  class="form-control lastFieldTable">
                                                <div class="item-actions">
                                                    <i class="fa fa-times-circle removeIcon removeEmpTask"></i>
                                                </div>
                                            </td>                     
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="" style="text-align: right;margin-right: 15px;">
                                    <strong class="AddTaskTableRow" style="font-size: 15px;
                                    text-decoration: underline;cursor: pointer;">Add Task Row</strong>
                                </div>
                            </div>
                        </div>
                        <!-- Task -->
                        
                        <!-- end task -->
                    </div>
                    
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/mom/list" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> 

<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-timepicker.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/multiple_email/jquery.email.multiple.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

    var area_label = "<?=$dylabels->area_label;?>";
    var resource_label = "<?=$dylabels->resource_label;?>";

    $('#department_id_id').select2({
        placeholder:"Select "+area_label
    });
    $('#locationList').select2({
        placeholder:"Select "+resource_label
    });

    $('#subResourceList').select2({
        placeholder:"Select Sub Resource"
    });

    $('#meetingTypeId').select2({
        placeholder:"Select Meeting"
    });  
    
    $('[name="mom_person_name[]"]').select2({
        placeholder:"Select Employee"
    });

    /*$('[name="mom_task_person_name[]"]').select2({
        placeholder:"Select Employee"
    });*/

    $('#m_datetimepicker_starttime').timepicker({
        showMeridian: true,
        todayHighlight: true,
        autoclose: true,
        startView: 1,
        minView: 0,
        maxView: 1,
        forceParse: 0,
        pickerPosition: 'bottom-left'
    });
    $('#m_datetimepicker_endtime').timepicker({
        showMeridian: true,
        todayHighlight: true,
        autoclose: true,
        startView: 1,
        minView: 0,
        maxView: 1,
        forceParse: 0,
        pickerPosition: 'bottom-left'
    });
    
    $(document).on('focus', '.m_datepicker_targetDate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
</script>
<script type="text/javascript">
    $('#department_id_id').select2({
        placeholder:"Select Area"
    });
    $('#locationList').select2({
        placeholder:"Select Resource"
    });
    
    function getLocation(department_id){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartment",
            type : 'GET',
            data : {department_id:department_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#locationList').find('option').remove();
                $('#locationList').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) { 
                        var selected = "";
                        if(typeof location_id_edit !='undefined'){
                            var selected = "selected";
                        }  
                        $('#locationList').append($("<option "+selected+"></option>")
                                        .attr("value",value.location_id)
                                        .text(value.location_name)); 
                    });
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
    $("#department_id_id").on("change",function(){
        var department_id = $(this).val();
        getLocation(department_id);
    });
    
    function getMachine(location_id){
        $.ajax({
            url : site_url+"admin/material/MaterialController/SubresourceListFromlocationWise",
            type : 'GET',
            data : {location_id:location_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#subResourceList').find('option').remove();
                $('#subResourceList').append($("<option></option>").attr("value",'').text("---Select Sub Resource---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) { 
                        var selected = "";
                        if(typeof machine_id_edit !='undefined'){
                            var selected = "selected";
                        }  
                        $('#subResourceList').append($("<option "+selected+"></option>")
                                        .attr("value",value.subresource_id)
                                        .text(value.subresource_name)); 
                    });
                }
                else
                { 
                    var selected = "selected";
                   $('#subResourceList').append($("<option "+selected+"></option>")
                                        .attr("value","General")
                                        .text('General'));  
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
    
    $("#locationList").on("change",function(){
        var location_id = $(this).val();
        // getMachine(location_id);
    });  
</script>
<script>
        $(document).ready(function($){
            let data = []
            $("#essai").email_multiple({
                data: data    
            });  
        });

        $(document).on('change', 'input', function() {
            var email_id = $(this).val();
            var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
            var r_mom_id = $('#random_mom_id').val();
            if(!emailReg.test(email_id)) {
            
           }
           else
           {
              $.ajax({
                url : site_url+"admin/mom/MomController/insertvendoremail",
                type : 'GET',
                data : {email_id:email_id,r_mom_id:r_mom_id},
                cache: false,
                timeout: 20000,
                success : function(data) { 
                         
                  getvendoremail(data);
                    
                },
                error : function(request,error)
                {
                    $("#loading_ajax").hide();
                    return;
                }
            });
           }
        });

     function getvendoremail(id){
        $.ajax({
            url : site_url+"admin/mom/MomController/vendoremailList",
            type : 'GET',
            data : {id: id},
            cache: false,
            timeout: 20000,
            success : function(data) {              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) { 
                        var selected = "";
                        if(typeof location_id_edit !='undefined'){
                            var selected = "selected";
                        }  
                        $('#vendorlist').append($("<option "+selected+"></option>")
                                        .attr("value",value.vendor_email)
                                        .text(value.vendor_email)); 
                    });
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
    </script>

<script type="text/javascript">

    $(".AddPointTable").click(function(){
        $('.mydatepickers').datepicker('destroy');
        var $tableBody = $("#pointView").find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    });

    $(".AddPersonVendorTable").click(function(){
        var $tableBody = $("#personVendorTable").find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    });

    $("#personType").change(function(e){

        var person_type = $(this).val();

        if(person_type == 'Vendor' || person_type == '3P')
        {
            $(".personTypeVendor3p").css("display","block");
            $(".personTypeEmployee").css("display","none");
            $(".personTypeEmployee_edit").css("display","none");
            $(".personTypeVendor3p_edit").css("display","block");
        }
        else
        {
            $(".personTypeVendor3p").css("display","none");
            $(".personTypeEmployee").css("display","block");
            $(".personTypeEmployee_edit").css("display","block");
            $(".personTypeVendor3p_edit").css("display","none");
        }
    }).trigger("change");

    $(".addPlusIconPerson").click(function(){
        var person_type = $("#personType option:selected").val();
        var person_type_div = person_type =='Employee' ? 'personTypeEmployee' : 'personTypeVendor3p';
        $( "."+person_type_div +':first').clone().appendTo( ".personTypeView" );
    });
</script>

<script type="text/javascript">
    
    $("#meetingTypeId").change(function(e){
        var meeting_type = $(this).val();
        if(meeting_type == 'Immediate'){
            $("#ImmediateMeeting").css("display","block");
            $("#ScheduledMeeting").css("display","none");
            $('[name^="mom_person_name"]').select2();
        }
        else{
            $("#ImmediateMeeting").css("display","none");
            $("#ScheduledMeeting").css("display","block");
        }
    }).trigger("change");

    $(".AddTaskTableRow").click(function(){

        var $tableBody = $("#TaskTableMOM").find("tbody"),
        $trLast = $tableBody.find("tr:last").find("select");
        $tableBody.append('<tr><td><input type="text" name="mom_task_question[]" value="" class="form-control"></td><td><select class="form-control" name="mom_task_person_name[]">'+$trLast.html()+'</select></td><td><input type="text" name="mom_task_targetdate[]" value="" class="form-control m_datepicker_targetDate"></td><td><input type="file" name="mom_task_file[]" value="" class="form-control  lastFieldTable"><div class="item-actions"><i class="fa fa-times-circle removeIcon removeEmpTask"></i></div></td></tr>');
        //$('[name^="mom_task_person_name"]').select2();
    });
    
    $('#TaskTableMOM').on('click', '.removeEmpTask', function(e){
        if ( $('#TaskTableMOM tbody tr').length === 1 ) return;
        $(this).parents("tr").fadeOut('slow', function () {
            $(this).remove();
        });
        //var id_type = $(this).data("rel");
        //removeDataFromDatabase(id_type);
    });
    $('#personEmployeeTable').on('click', '.removeEmp', function(e){
        if ( $('#personEmployeeTable tbody tr').length === 1 ) return;
        $(this).parents("tr").fadeOut('slow', function () {
            $(this).remove();
        });
    });
    $('#personVendorTable').on('click', '.removeVendor', function(e){
        if ( $('#personVendorTable tbody tr').length === 1 ) return;
        $(this).parents("tr").fadeOut('slow', function () {
            $(this).remove();
        });
    });
</script>
<script type="text/javascript">
    
        //Plug-in function for the bootstrap version of the multiple email
        // $(function() {
        //     //To render the input device to multiple email input using BootStrap icon
        //     $('#example_emailBS').multiple_emails({position: "bottom"});
        //     //OR $('#example_emailBS').multiple_emails("Bootstrap");
            
        //     //Shows the value of the input device, which is in JSON format
        //     $('#current_emailsBS').text($('#example_emailBS').val());
        //     $('#example_emailBS').change( function(){
        //         $('#current_emailsBS').text($(this).val());
        //     });
        // });
        
        
        //Plug-in function for the bootstrap version of the multiple email
        $(function() {
            //To render the input device to multiple email input using a simple hyperlink text
            $('#example_emailB').multiple_emails({theme: "Basic"});
            
            //Shows the value of the input device, which is in JSON format
            $('#current_emailsB').text($('#example_emailB').val());
            $('#example_emailB').change( function(){
                $('#current_emailsB').text($(this).val());
            });
        });
    </script>
    <script type="text/javascript">
        (function( $ ){
      
    $.fn.multiple_emails = function(options) {
        
        // Default options
        var defaults = {
            checkDupEmail: true,
            theme: "Bootstrap",
            position: "top"
        };
        
        // Merge send options with defaults
        var settings = $.extend( {}, defaults, options );
        
        var deleteIconHTML = "";
        if (settings.theme.toLowerCase() == "Bootstrap".toLowerCase())
        {
            deleteIconHTML = '<a href="#" class="multiple_emails-close" title="Remove"><span class="fa fa-remove"></span></a>';
        }
        else if (settings.theme.toLowerCase() == "SemanticUI".toLowerCase() || settings.theme.toLowerCase() == "Semantic-UI".toLowerCase() || settings.theme.toLowerCase() == "Semantic UI".toLowerCase()) {
            deleteIconHTML = '<a href="#" class="multiple_emails-close" title="Remove"><i class="remove icon"></i></a>';
        }
        else if (settings.theme.toLowerCase() == "Basic".toLowerCase()) {
            //Default which you should use if you don't use Bootstrap, SemanticUI, or other CSS frameworks
            deleteIconHTML = '<a href="#" class="multiple_emails-close" title="Remove"><i class="basicdeleteicon">Remove</i></a>';
        }
        
        return this.each(function() {
            //$orig refers to the input HTML node
            var $orig = $(this);
            var $list = $('<ul class="multiple_emails-ul" />'); // create html elements - list of email addresses as unordered list

            if ($(this).val() != '' && IsJsonString($(this).val())) {
                $.each(jQuery.parseJSON($(this).val()), function( index, val ) {
                    $list.append($('<li class="multiple_emails-email"><span class="email_name" data-email="' + val.toLowerCase() + '">' + val + '</span></li>')
                      .prepend($(deleteIconHTML)
                           .click(function(e) { $(this).parent().remove(); refresh_emails(); e.preventDefault(); })
                      )
                    );
                });
            }
            
            var $input = $('<input type="text" class="multiple_emails-input text-left" />').on('keyup', function(e) { // input
                $(this).removeClass('multiple_emails-error');
                var input_length = $(this).val().length;
                
                var keynum;
                if(window.event){ // IE                 
                    keynum = e.keyCode;
                }
                else if(e.which){ // Netscape/Firefox/Opera                 
                    keynum = e.which;
                }
                
                //if(event.which == 8 && input_length == 0) { $list.find('li').last().remove(); } //Removes last item on backspace with no input
                
                // Supported key press is tab, enter, space or comma, there is no support for semi-colon since the keyCode differs in various browsers
                if(keynum == 9 || keynum == 32 || keynum == 188) { 
                    display_email($(this), settings.checkDupEmail);
                }
                else if (keynum == 13) {
                    display_email($(this), settings.checkDupEmail);
                    //Prevents enter key default
                    //This is to prevent the form from submitting with  the submit button
                    //when you press enter in the email textbox
                    e.preventDefault();
                }

            }).on('blur', function(event){ 
                if ($(this).val() != '') { display_email($(this), settings.checkDupEmail); }
            });

            var $container = $('<div class="multiple_emails-container" />').click(function() { $input.focus(); } ); // container div
 
            // insert elements into DOM
            if (settings.position.toLowerCase() === "top")
                $container.append($list).append($input).insertAfter($(this));
            else
                $container.append($input).append($list).insertBefore($(this));

            /*
            t is the text input device.
            Value of the input could be a long line of copy-pasted emails, not just a single email.
            As such, the string is tokenized, with each token validated individually.
            
            If the dupEmailCheck variable is set to true, scans for duplicate emails, and invalidates input if found.
            Otherwise allows emails to have duplicated values if false.
            */
            function display_email(t, dupEmailCheck) {
                
                //Remove space, comma and semi-colon from beginning and end of string
                //Does not remove inside the string as the email will need to be tokenized using space, comma and semi-colon
                var arr = t.val().trim().replace(/^,|,$/g , '').replace(/^;|;$/g , '');
                //Remove the double quote
                arr = arr.replace(/"/g,"");
                //Split the string into an array, with the space, comma, and semi-colon as the separator
                arr = arr.split(/[\s,;]+/);
                
                var errorEmails = new Array(); //New array to contain the errors
                
                var pattern = new RegExp(/^((([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+(\.([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+)*)|((\x22)((((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(([\x01-\x08\x0b\x0c\x0e-\x1f\x7f]|\x21|[\x23-\x5b]|[\x5d-\x7e]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(\\([\x01-\x09\x0b\x0c\x0d-\x7f]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))))*(((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(\x22)))@((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)+(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.?$/i);
                
                for (var i = 0; i < arr.length; i++) {
                    //Check if the email is already added, only if dupEmailCheck is set to true
                    if ( dupEmailCheck === true && $orig.val().indexOf(arr[i]) != -1 ) {
                        if (arr[i] && arr[i].length > 0) {
                            new function () {
                                var existingElement = $list.find('.email_name[data-email=' + arr[i].toLowerCase().replace('.', '\\.').replace('@', '\\@') + ']');
                                existingElement.css('font-weight', 'bold');
                                setTimeout(function() { existingElement.css('font-weight', ''); }, 1500);
                            }(); // Use a IIFE function to create a new scope so existingElement won't be overriden
                        }
                    }
                    else if (pattern.test(arr[i]) == true) {
                        $list.append($('<li class="multiple_emails-email"><span class="email_name" data-email="' + arr[i].toLowerCase() + '">' + arr[i] + '</span></li>')
                              .prepend($(deleteIconHTML)
                                   .click(function(e) { $(this).parent().remove(); refresh_emails(); e.preventDefault(); })
                              )
                        );
                    }
                    else
                        errorEmails.push(arr[i]);
                }
                // If erroneous emails found, or if duplicate email found
                if(errorEmails.length > 0)
                    t.val(errorEmails.join("; ")).addClass('multiple_emails-error');
                else
                    t.val("");
                refresh_emails ();
            }
            
            function refresh_emails () {
                var emails = new Array();
                var container = $orig.siblings('.multiple_emails-container');
                container.find('.multiple_emails-email span.email_name').each(function() { emails.push($(this).html()); });
                $orig.val(JSON.stringify(emails)).trigger('change');
            }
            
            function IsJsonString(str) {
                try { JSON.parse(str); }
                catch (e) { return false; }
                return true;
            }
            
            return $(this).hide();
        });    
    };
    
})(jQuery);

        //Plug-in function for the bootstrap version of the multiple email
        $(function() {
            //To render the input device to multiple email input using BootStrap icon
            $('#example_emailBS').multiple_emails({position: "bottom"});
            //OR $('#example_emailBS').multiple_emails("Bootstrap");
            
            //Shows the value of the input device, which is in JSON format
        $('#current_emailsBS').text($('#example_emailBS').val());
//          $('#example_emailBS').change( function(){
//              $('#current_emailsBS').text($(this).val());
            
        });      
    </script>