<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<?php $this->load->view("layout/header");?>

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
                                Module Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/module/insert" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($module_id)) { ?>
                        <input type="hidden" name="module_id" value="<?=$module_id;?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <!-- <div class="form-group m-form__group row">
                            <label for="example-text-input" class="form-label">
                                Module Type
                            </label>
                            <select class="form-control" name="module_static_id" required>
                                <option value="">---Select Module Type---</option>
                                <?php
                                    foreach ($moduletype_list as $key => $value) {
                                ?>
                                <option value="<?=$value->ms_id;?>" <?=isset($edit_data) && $edit_data->module_static_id == $value->ms_id ? 'selected' : '';?>><?=$value->module_name;?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div> -->
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Module Name<span id="alert">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($module_id) ? $edit_data->module_name : '';?>" id="example-email-input" name="module_name" required="">
                        </div>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Module Description
                            </label>
                            <textarea class="form-control m-input" name="module_description"><?=isset($module_id) ? $edit_data->module_description : '';?></textarea>
                        </div>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Module Image
                            </label>
                            <input class="form-control m-input" type="file" accept="image/*" value="" id="example-email-input" name="module_image" onchange="readImageUpload(this);">
                            <img id="imagepreview" src="" alt="" />
                            <?php
                                if(isset($edit_data) && $edit_data->module_image !=''){
                            ?>
                                <img src="<?=site_url();?>uploads/module_image/<?=$edit_data->module_image;?>" width="100" height="100">
                            <?php
                                }
                            ?>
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
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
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
            <div id="questionListFilter">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th title="Field #2">
                                Module Name
                            </th>
                            <th>
                                Module Image
                            </th>
                            <th title="Field #4">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($module_list !=''){
                                foreach ($module_list as $key => $value) {
                        ?>
                        <tr>
                            <td>
                                <?=$value->module_name;?>
                            </td>
                            <td>
                                <?php
                                if($value->module_image !=''){
                                ?>
                                    <img src="<?=site_url();?>uploads/module_image/<?=$value->module_image;?>" width="50" height="50">
                                <?php
                                    }
                                ?>
                            </td>
                            <td>
                                <a href="<?=site_url();?>admin/module/list?module_id=<?=$value->module_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                <!-- <a href="<?=site_url();?>admin/module/delete/<?=$value->module_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a> -->
                            </td>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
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