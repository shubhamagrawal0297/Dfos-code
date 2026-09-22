<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>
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
                                SHEDULE MEETING
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mom/insert" id="momInsert" novalidate>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($mom_id)) { ?>
                        <input type="hidden" name="mom_id" value="<?=$mom_id;?>">
                    <?php } ?>
                    <input type="hidden" name="meeting_type" value="Scheduled">
                    <div class="m-portlet__body">
                       <div class="row col-md-12">
                           <!--  <div class="col-md-4">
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
                            <!-- <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Sub Resource</label>
                                    <select class="form-control m-select2" id="subResourceList" name="subresource_id[]" multiple>
                                        <option value="">---Select Sub Resource---</option>
                                        
                                    </select>
                                </div>
                            </div> -->
                        </div>
                        <div class="row col-md-12" style="margin-top: 20px;">
                            <!-- <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Meeting Type
                                    </label>
                                    <select class="form-control m-select2" id="meetingTypeId" name="meeting_type">
                                        <option value="Scheduled">Scheduled</option>
                                        <option value="Immediate">Immediate</option>
                                    </select>
                                </div>
                            </div> -->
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

                                                <!-- <div class="item-actions">
                                                    <i class="fa fa-times-circle removeIcon removeVendor"></i>
                                                </div> -->

                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- <div class="" style="text-align: right;margin-right: 15px;">
                                    <strong class="AddPersonVendorTable" style="font-size: 15px;
                                    text-decoration: underline;cursor: pointer;">Add Vendor/3P Row</strong>
                                </div> -->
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
                                    <input class="form-control m-input" type="text" value="<?=isset($mom_id) ? $edit_data->mom_location : '';?>"  name="mom_location" required="">
                                </div>
                            </div>
                        </div>
                        <div class="form-group m-form__group row" style="margin-top: 20px;">
                            <div class="col-md-12" id="ImmediateMeeting">
                                <table class="table table-bordered" id="TaskTableMOM">
                                    <thead>
                                        <tr>
                                            <th style="width: 28%;">Task / Point</th>
                                            <th style="width: 20%;">Person</th>
                                            <th >Target Date</th>
                                            <th style="width: 27%;">File</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="text" name="mom_task_question[]" value="" class="form-control">
                                            </td>
                                            <td>
                                                <select class="form-control m-select2" name="mom_task_person_name[]" id="vendorlist">
                                                    <option value="">--Select Employee--</option>
                                                    <?php
                                                        foreach ($user_list as $key => $value) {
                                                    ?>
                                                        <option value="<?=$value->user_id;?>####<?=$value->firstname.' '.$value->lastname;?>"><?=$value->firstname.' '.$value->lastname;?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="mom_task_targetdate[]" value="" class="form-control m_datepicker_targetDate">
                                            </td>
                                            <td>
                                                <input type="file" name="mom_task_file"  value="" class="form-control lastFieldTable">
                                                <div class="item-actions">
                                                    <i class="fa fa-times-circle removeIcon removeEmpTask"></i>
                                                </div>
                                            </td>
                                            <!-- <td>
                                                <input type="text" name="mom_task_question[]" value="" class="form-control lastFieldTable">
                                                
                                                <div class="item-actions">
                                                    <i class="fa fa-times-circle removeIcon removeEmpTask"></i>
                                                </div>
                                            </td> -->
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
 <script>
        $(document).ready(function($){
            let data = [
                
            ]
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

     $('[name="mom_task_person_name[]"]').select2({
        placeholder:"Select Employee"
    });

    $('#m_datetimepicker_starttime').timepicker({
        //format: "H:i",
        //timeFormat:"hh:ii",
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
        //format: "H:i",
        //timeFormat:"hh:ii",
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

    if(typeof department_id_edit !='undefined'){
        getLocation(department_id_edit);
    }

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

    $(".AddPersonEmployeeTable").click(function(){
        /*var $tableBody = $("#personEmployeeTable").find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);*/

        var $tableBody = $("#personEmployeeTable").find("tbody"),
        $trLast = $tableBody.find("tr:last").find("select");
        $tableBody.append('<tr><td><select class="form-control lastFieldTable m-select2" name="mom_person_name[]">'+$trLast.html()+'</select><div class="item-actions"><i class="fa fa-times-circle removeIcon removeEmp"></i></div></td></tr>');
        $('[name^="mom_person_name"]').select2();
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
        /*var $tableBody = $("#TaskTableMOM").find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);*/


        var $tableBody = $("#TaskTableMOM").find("tbody"),
        $trLast = $tableBody.find("tr:last").find("select");
        $tableBody.append('<tr><td><input type="text" name="mom_task_question[]" value="" class="form-control"></td><td><select class="form-control m-select2" name="mom_task_person_name[]">'+$trLast.html()+'</select></td><td><input type="text" name="mom_task_targetdate[]" value="" class="form-control m_datepicker_targetDate"></td><td><input type="file" name="mom_task_file[]" value="" class="form-control  lastFieldTable"><div class="item-actions"><i class="fa fa-times-circle removeIcon removeEmpTask"></i></div></td></tr>');
        $('[name^="mom_task_person_name"]').select2();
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