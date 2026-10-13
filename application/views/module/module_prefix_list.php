<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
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
                                Module Prefix Setting
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="mod_pref_form" method="post" action="<?=site_url();?>admin/module/prefix/insert">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($mp_id)) { ?>
                        <input type="hidden" name="mp_id" value="<?=$mp_id;?>">
                    <?php } ?>
                    
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <label for="example-text-input" class="form-label">
                                Module <span class="required-star">*</span>
                            </label>
                            <select class="form-control m-select2" name="module_id" id="module_id" <?=isset($edit_data) ? 'disabled' : 'required'?>>
                                <option value="">---Select Module---</option>
                                <?php
                                    foreach ($module_list as $key => $value) {
                                ?>
                                <option value="<?=$value->module_id;?>" <?=isset($edit_data) && $edit_data->module_id == $value->module_id ? 'selected' : '';?>><?=$value->module_name;?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Module Prefix <span class="required-star">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($mp_id) ? $edit_data->prefix : '';?>" id="example-email-input" name="prefix" required="">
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
            <!--begin: Search Form -->
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="form-group m-form__group row align-items-center">
                            <div class="col-md-4">
                                <div class="m-input-icon m-input-icon--left">
                                    <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="la la-search"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <div id="questionListFilter">
                <table class="m-datatable" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th title="Field #2">
                                Module Name
                            </th>
                            <th>
                                Prefix
                            </th>
                            <th title="Field #4">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($module_pList !=''){
                                foreach ($module_pList as $key => $value) {

                                    $module_data = $this->CommonConnectionModel->getIdWiseData("modules","module_id",$value->module_id);
                        ?>
                        <tr>
                            <td>
                                <?=$module_data->module_name;?>
                            </td>
                            <td>
                                <?=$value->prefix;?>
                            </td>
                            <td>
                                <a href="<?=site_url();?>admin/module/prefix/list?mp_id=<?=$value->id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                <!-- <a href="<?=site_url();?>admin/module/plantwise/delete/<?=$value->mp_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a> -->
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

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#module_id').select2({
        placeholder:"Select Module"
    });
</script>
