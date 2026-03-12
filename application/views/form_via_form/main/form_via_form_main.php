<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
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
                                Main Form Create
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/main/store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php if(isset($fvf_main_form_id)) { ?>
                        <input type="hidden" name="id" value="<?=$fvf_main_form_id;?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-12">
                                <label for="example-email-input" class="form-label">
                                    Form Name<span id="alert">*</span>
                                </label>
                                <input class="form-control m-input" type="text" value="<?=isset($fvf_main_form_id) ? $edit_data->fvf_main_form_name : '';?>"  name="fvf_main_form_name" required="">
                            </div>
                            <div class="col-md-4 mt-3">
                                <label class="form-label">Assigned Users<span id="alert">*</span></label>
                                <select class="form-control m-select2" id="assigned_users" name="assigned_users[]" multiple="" required>
                                    <option value="">---Select User---</option>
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
                            <div class="col-md-4 mt-3">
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
                            <div class="col-md-4 mt-3">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><?=$dylabels->resource_label;?></label>
                                    <select class="form-control m-select2" id="fvfmain_resources" name="fvfmain_resources[]" multiple>
                                        <option value="">---Select <?=$dylabels->resource_label;?>---</option>
                                        <?php
                                            foreach ($resource_list as $key => $value) {
                                            if($edit_data && $edit_data->fvfmain_resources && in_array($value->location_id, explode(',', $edit_data->fvfmain_resources))) {
                                                $selected = "selected";
                                            }else{
                                                $selected = "";
                                            }
                                        ?>
                                            <option value="<?=$value->location_id;?>" <?=$selected;?>><?=$value->location_name;?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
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
                                    <a href="<?=site_url();?>admin/formviaform/main/list" class="btn btn-secondary"> Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Form Name</th>
                        <th>Assigned Users</th>
                        <th>Approvers</th>
                        <th>Resources</th>
                        <th width="20%">Action</th>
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

                            $fvfmain_resources = "";
                            if($value->fvfmain_resources){
                                $resource_data = $this->LocationModel->getResourcesName($value->fvfmain_resources);
                                $fvfmain_resources = $resource_data ? $resource_data->name : "";
                            }
                    ?>
                    <tr>
                        <td><a href="<?=site_url();?>admin/formviaform/sub/list?fvf_main_form_id=<?=$value->fvf_main_form_id;?>" style="color: #1B7EBC;"><?=$value->fvf_main_form_name;?></a></td>
                        <td><?=$assigned_users;?></td>
                        <td><?=$approver_users;?></td>
                        <td><?=$fvfmain_resources;?></td>
                        <td width="20%">
                            <a href="<?=site_url();?>admin/formviaform/main/field/create/<?=$value->fvf_main_form_id;?>" title="Add Question"><i class="fa fa-eye deleteIcon mr-3" aria-hidden="true"></i></a>
                            <a href="<?=site_url();?>admin/formviaform/main/generate/excel/<?=$value->fvf_main_form_id;?>"><i class="fa fa-download deleteIcon mr-3"></i></a>
                            <a href="<?=site_url();?>admin/formviaform/main/list?id=<?=$value->fvf_main_form_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/formviaform/main/delete/<?=$value->fvf_main_form_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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
    $('#assigned_users').select2({
        placeholder:"Select User"
    });
    $('#approver_users').select2({
        placeholder:"Select Approver"
    });
    var resource_label = '<?=$dylabels->resource_label;?>';
    $('#fvfmain_resources').select2({
        placeholder:"Select "+resource_label
    });
</script>