<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .add_plus_div{
        text-align: right;
        margin-right: 28px;
        margin-top: -17px;
    }
    .add_plus_icon{
        font-size: 23px;cursor: pointer;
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
                                MOM TASK ADD
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
            <div class="m-portlet__body row">
                <div class="col-md-12">
                <p style="text-align: center;text-decoration: underline;font-weight: bold;">Meeting No : <?=$mom_data->mom_no;?></p>
            </div>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <p><strong>Meeting Subject</strong> : <?=$mom_data->mom_subject;?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Meeting Date</strong> : <?=$mom_data->mom_date;?></p>
                </div>
            </div>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <p><strong>Meeting StartTime</strong> : <?=$mom_data->mom_start_time;?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Meeting EndTime</strong> : <?=$mom_data->mom_end_time;?></p>
                </div>
            </div>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Employee Name</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $employee_list = $mom_data->employee_list;

                                foreach ($employee_list as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value->person_name;?></td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Vendor/3p Name</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $vendor_3p_list = $mom_data->vendor_3p_list;

                                foreach ($vendor_3p_list as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value->person_name;?></td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <hr>
            <div class="col-md-12">
                <p><strong>Meeting Description</strong>
                <p><?=$mom_data->mom_description;?></p>
            </div>
            <hr>
            <div class="col-md-12">
                <p><strong>Meeting Location</strong>
                <p><?=$mom_data->mom_location;?></p>
            </div>
            
        </div>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mom/task/byme/insert" id="momInsert" novalidate>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($mom_id)) { ?>
                        <input type="hidden" name="mom_id" value="<?=$mom_id;?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row" style="margin-top: 10px;">
                            <?php if($task_list !='' && count($task_list) > 0) { ?>
                            <div class="col-md-12 row">
                                <div class="col-md-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th><strong>Task Name</strong></th>
                                                <th><strong>Assigned to</strong></th>
                                                <th><strong>Target Date</strong></th>
                                                <th><strong>Status</strong></th>
                                                <th><strong>Remark</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($task_list as $key => $value) {
                                            ?>
                                            <tr>
                                                <td><?=$value->mom_task_question;?></td>
                                                <td><?=$value->firstname." ".$value->lastname;?></td>
                                                <td><?=$value->mom_task_targetdate;?></td>
                                                <td><?=$value->mom_task_status == 1 ? "Completed" : "Pending";?></td>
                                                <td><?=$value->mom_task_remark;?></td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php } ?>

                            <div class="col-md-12">
                                <hr>
                                <table class="table table-bordered" id="TaskTableMOM">
                                    <thead>
                                        <tr>
                                            <th style="width: 30%;">Responsibility</th>
                                            <th>Target Date</th>
                                            <th>Task</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <select class="form-control" name="mom_responsibility_id[]" id="mom_responsibility_id">
                                                    <option value="">--Select Employee--</option>
                                                    <?php
                                                        foreach ($user_list as $key => $value) {
                                                    ?>
                                                        <option value="<?=$value->user_id;?>"><?=$value->firstname." ".$value->lastname;?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="mom_task_targetdate[]" value="" class="form-control m_datepicker_targetDate">
                                            </td>
                                            <td>
                                                <input type="text" name="mom_task_question[]" value="" class="form-control">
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
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    $('[name^="mom_responsibility_id"]').select2({
        placeholder:"Select Employee"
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

    $(".AddTaskTableRow").click(function(){
        /*var $tableBody = $("#TaskTableMOM").find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);*/

        var $tableBody = $("#TaskTableMOM").find("tbody"),
        $trLast = $tableBody.find("tr:last").find("select");

        $tableBody.append('<tr><td><select class="form-control m-select2" name="mom_responsibility_id[]">'+$trLast.html()+'</select></td><td><input type="text" name="mom_task_targetdate[]" value="" class="form-control m_datepicker_targetDate"></td><td><input type="text" name="mom_task_question[]" value="" class="form-control"></td></tr>');
        $('[name^="mom_responsibility_id"]').select2();
    });

</script>