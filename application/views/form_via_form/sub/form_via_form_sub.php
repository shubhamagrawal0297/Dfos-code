<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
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
                                Sub Form Create
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/sub/store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($fvf_sub_form_id)) { ?>
                        <input type="hidden" name="id" value="<?=$fvf_sub_form_id;?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            
                            <div class="col-md-12">
                                <label for="example-email-input" class="form-label">
                                    Form Name<span id="alert">*</span>
                                </label>
                                <input class="form-control m-input" type="text" value="<?=isset($fvf_sub_form_id) ? $edit_data->fvf_sub_form_name : '';?>"  name="fvf_sub_form_name" required="">
                            </div>

                            <div class="col-md-6 mt-3" id="fvf_mainform_div">
                                <label for="example-email-input" class="form-label">
                                    Main Form Name<span id="alert">*</span>
                                </label>
                                <select class="form-control m-select2" id="main_form_id" name="fvf_main_form_id" required disabled >
                                    <option value="">---Select Form----</option>
                                    <?php
                                        foreach ($mainform_list as $key => $value) {
                                        if($edit_data && $edit_data->fvf_main_form_id && in_array($value->fvf_main_form_id, explode(',', $edit_data->fvf_main_form_id))) {
                                            $selected = "selected";
                                        }else if(!empty($fvf_main_form_id) && $value->fvf_main_form_id == $fvf_main_form_id ){
                                            $selected = "selected";
                                        }else{
                                            $selected = "";
                                        }
                                    ?>
                                        <option value="<?=$value->fvf_main_form_id;?>" <?=$selected;?>><?=$value->fvf_main_form_name;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                                <input type="hidden" name="fvf_main_form_id" value="<?=(!empty($fvf_main_form_id) ? $fvf_main_form_id : '');?>">
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Assigned Users<span id="alert">*</span></label>
                                <select class="form-control m-select2" id="assigned_users" name="assigned_users[]" multiple="" required>
                                    <?php
                                        foreach ($user_list as $key => $value) {
                                        if($edit_data && $edit_data->assigned_users && in_array($value->user_id, explode(',', $edit_data->assigned_users))) {
                                            $selected = "selected";
                                        }else{
                                            $selected = "";
                                        }
                                    ?>
                                        <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6 mt-3">
                                <label class="form-label">Approvers<span id="alert">*</span></label>
                                <select class="form-control m-select2" id="approver_users" name="approver_users[]" multiple="" required>
                                    <?php
                                        foreach ($user_list as $key => $value) {
                                        if($edit_data && $edit_data->approver_users && in_array($value->user_id, explode(',', $edit_data->approver_users))) {
                                            $selected = "selected";
                                        }else{
                                            $selected = "";
                                        }
                                        if($value->user_type == "Approver"){
                                    ?>
                                        <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-12 mt-3">
                                <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_allow_multiple_audit" value="1" <?=(isset($edit_data) && $edit_data->is_allow_multiple_audit == 1) ? "checked": ''; ?>> Is Allow Multiple Audit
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
                                    <a href="<?=site_url();?>admin/formviaform/sub/list?fvf_main_form_id=<?=$fvf_main_form_id?>" class="btn btn-secondary"> Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php if($user_role == 5 || $user_role == 2) { ?>
    <div class="row">
        <div class="col-md-12" style="margin-bottom: 20px;text-align: right;">
            <a href="<?=site_url();?>admin/formviaform/sub/form/orderchange?fvf_main_form_id=<?=$fvf_main_form_id?>"><button class="btn btn-primary">Change Form Sequence</button></a>
        </div>
        <?php if($mainform_data && $mainform_data->is_sequence_wise_audit == "0"){?>
        <div class="col-md-12 ml-2" style="margin-bottom: 20px;text-align: right;">
            <a href="<?=site_url();?>admin/formviaform/workflow/list/<?=$fvf_main_form_id?>"><button class="btn btn-primary">Assign workflow</button></a>
        </div>
        <?php } ?>
    </div>
    <?php } ?>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID No.</th>
                        <th>Form Name</th>
                        <th>Main Form</th>
                        <th>Assigned Users</th>
                        <th>Approvers</th>
                        <th>Allow Multiple Audit</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($form_list as $key => $value) {
                            $assigned_users = "";
                            if($value->assigned_users){
                                $assigned_users = $this->User->getUsernamesFromIds($value->assigned_users);
                            }

                            $approver_users = "";
                            if($value->approver_users){
                                $approver_users = $this->User->getUsernamesFromIds($value->approver_users);
                            }
                    ?>
                    <tr>
                        <td><?=$value->fvf_sub_form_id;?></td>
                        <td><a href="<?=site_url();?>admin/formviaform/sub/field/create/new/<?=$value->fvf_sub_form_id;?>" style="color: #1B7EBC;"><?=$value->fvf_sub_form_name;?></a></td>
                        <td><?=$value->fvf_main_form_name;?></td>
                        <td><?=$assigned_users;?></td>
                        <td><?=$approver_users;?></td>
                        <td><?=$value->is_allow_multiple_audit == 1 ? "Yes" : "No";?></td>
                        <td>
                            <a href="<?=site_url();?>admin/formviaform/sub/generate/excel/<?=$value->fvf_sub_form_id;?>"><i class="fa fa-download deleteIcon mr-3"></i></a>
                            <a href="<?=site_url();?>admin/formviaform/sub/list?id=<?=$value->fvf_sub_form_id;?>&fvf_main_form_id=<?=$fvf_main_form_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/formviaform/sub/delete/<?=$value->fvf_sub_form_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                    </tr>
                    <?php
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
<script type="text/javascript">
    $('#sample_1').dataTable({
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
</script>

<script type="text/javascript">
    $('#main_form_id').select2({
        placeholder:"Select Main form"
    });
    $('#assigned_users').select2({
        placeholder:"Select User"
    });
    $('#approver_users').select2({
        placeholder:"Select Approver"
    });
</script>