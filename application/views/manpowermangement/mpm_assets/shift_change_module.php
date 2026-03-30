<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>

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
                                Shift Change Module
                            </h3>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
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
                                Shift Update
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mpm/shiftUpdate/store">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="m-portlet__body">
                        
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <!--<div class="card">
                                    <div class="card-body">-->
                                        <h4 class="card-title">From</h4>
                                        <div class="form-group m-form__group row">
                                            <label for="example-email-input" class="form-label">
                                                Emp no.<span id="alert">*</span>
                                            </label>
                                            <select class="form-control m-select2" name="emp_no_from">
                                                <option value="">--Select Employee--</option>
                                                <?php
                                                    foreach ($mpm_assets_list as $key => $value_emp) {
                                                ?>
                                                    <option value="<?=$value_emp->employee_id.'######'.$value_emp->firstname.' '.$value_emp->lastname.'######'.$value_emp->mpm_asset_shift;?>"> <?=$value_emp->employee_id;?> ( <?=$value_emp->firstname;?> <?=$value_emp->lastname;?> )</option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group m-form__group row">
                                            <label for="example-email-input" class="form-label">
                                                Name<span id="alert">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value=""  name="emp_name_from" required="">
                                        </div>
                                        <div class="form-group m-form__group row">
                                            <label for="example-email-input" class="form-label">
                                                Present Shift<span id="alert">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value=""  name="emp_shift_from" required="">
                                        </div>
                                    <!--</div>
                                </div>-->
                            </div>
                            <div class="col-md-6">
                                <!--<div class="card">
                                    <div class="card-body">-->
                                        <h4 class="card-title">To</h4>
                                        <div class="form-group m-form__group row">
                                            <label for="example-email-input" class="form-label">
                                                Emp no.<span id="alert">*</span>
                                            </label>
                                            <select class="form-control m-select2" name="emp_no_to">
                                                <option value="">--Select Employee--</option>
                                                <?php
                                                    foreach ($mpm_assets_list as $key => $value_emp) {
                                                ?>
                                                    <option value="<?=$value_emp->employee_id.'######'.$value_emp->firstname.' '.$value_emp->lastname.'######'.$value_emp->mpm_asset_shift;?>"> <?=$value_emp->employee_id;?> ( <?=$value_emp->firstname;?> <?=$value_emp->lastname;?> )</option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group m-form__group row">
                                            <label for="example-email-input" class="form-label">
                                                Name<span id="alert">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value=""  name="emp_name_to" required="">
                                        </div>
                                        <div class="form-group m-form__group row">
                                            <label for="example-email-input" class="form-label">
                                                Present Shift<span id="alert">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value=""  name="emp_shift_to" required="">
                                        </div>
                                    <!--</div>
                                </div>-->
                            </div>
                        </div>


                        <div class="row col-md-12" style="margin-top: 20px;">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Date From<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m_datepicker_targetDate" type="text" value=""  name="date_from" required="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Date to<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m_datepicker_targetDate" type="text" value=""  name="date_to" required="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Reason For Change<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value=""  name="reason" required="">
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
                                    <a href="<?=site_url();?>admin/mpm/assets/list" class="btn btn-secondary">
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
    
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body table-responsive ">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            Emp ID From
                        </th>
                        <th title="Field #2">
                            Employee Name 1
                        </th>
                        <th title="Field #4">
                            Shift From
                        </th>
                        <th>
                            Emp ID To
                        </th>
                        <th title="Field #4">
                            Employee Name 2
                        </th>
                        <th>
                            Shift To
                        </th>
                        <th>
                        	Date from
                        </th>
                        <th>
                            Date to
                        </th>
                        <th>
                            Reason
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        //print_r($shift_change_data);
                        if(isset($shift_change_data) && $shift_change_data !=''){
                            foreach ($shift_change_data as $key => $value) {
                                $from_emp_data = $this->Sitefunction->getIdWiseData("mpm_assets","employee_id",$value->emp_id_from);

                                $to_emp_data = $this->Sitefunction->getIdWiseData("mpm_assets","employee_id",$value->emp_id_to);
                    ?>
                    <tr>
                        <td>
                            <?=$value->emp_id_from?>
                        </td>
                        <td>
                            <?= $from_emp_data->firstname.' '.$from_emp_data->lastname;?>
                        </td>
                        <td>
                            <?=$value->emp_shift_from;?>
                        </td>
                        
                        <td>
                            <?=$value->emp_id_to?>
                        </td>
                        <td>
                            <?= $to_emp_data->firstname.' '.$to_emp_data->lastname;?>
                        </td>
                        <td>
                            <?=$value->emp_shift_to;?>
                        </td>
                        
                        <td>
                            <?=$value->date_from;?>
                        </td>
                        <td>
                            <?=$value->date_to;?>
                        </td>
                        <td>
                            <?=$value->reason;?>
                        </td>
                        
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-timepicker.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

    var oTable = $('#sample_1').dataTable({
        stateSave: true,
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            stateSave: true,
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                }
            ]
        });
    });
    
    $('[name="emp_no_from"], [name="emp_no_to"]').select2({
        placeholder:"Select Employee"
    });

    $('[name="emp_no_from"]').on("change",function(){
        var employee_id = $(this).val();
        var empstr = employee_id.split('######');
        var emp_name = empstr[1];
        var emp_shift = empstr[2];
        
        $('[name="emp_name_from"]').val(emp_name);
        $('[name="emp_shift_from"]').val(emp_shift);
    });

    $('[name="emp_no_to"]').on("change",function(){
        var employee_id = $(this).val();
        var empstr = employee_id.split('######');
        var emp_name1 = empstr[1];
        var emp_shift1 = empstr[2];
        
        $('[name="emp_name_to"]').val(emp_name1);
        $('[name="emp_shift_to"]').val(emp_shift1);
    });

    $(document).on('focus', '.m_datepicker_targetDate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
</script>
