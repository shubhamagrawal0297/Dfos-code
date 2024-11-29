<?php 
    $this->load->view("layout/header");
    $dylabels = $this->Sitefunction->getDynamicLables();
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
                                Bulk Sub Resource Upload
                            </h3>
                        </div>
                    </div>
                </div>

                <?php if($this->session->flashdata('success_csv')) { ?>
                    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
                    </div> 
                <?php  } ?>

                <?php if($this->session->flashdata('error_csv')){  ?>
                    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
                    </div> 
                <?php } ?>

                <form class="m-form m-form--fit m-form--label-align-right" id="location_csv_form" method="post" action="<?=site_url();?>admin/subresource/csv/store" enctype="multipart/form-data">

                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />

                    <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                    
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <input class="form-control m-input" type="file" accept=".csv" value="" name="subresource_csv_file" placeholder="Upload Department" required="" style="margin-bottom:10px;">
                                <a  href="<?=site_url();?>sample_csv/subresource_sample.csv" download>Download sample file</a>
                            </div>
                            <div class="col-3">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                SubResouce Add
                            </h3>
                            <div style="text-align: right;margin: 10px;">
                                <a class="btn btn-secondary" href="<?=site_url();?>admin/location/additionalinfo/add?location_id=<?=$resource_id;?>">Back</a>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/subresource/store" enctype="multipart/form-data">

                    <?php if(isset($subresource_id)) { ?>
                        <input type="hidden" name="id" value="<?=$subresource_id;?>">
                    <?php } ?>

                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                    
                    <input type="hidden" name="resource_id" value="<?=$resource_id;?>">

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="form-group m-form__group col-md-6">
                                <label for="example-email-input" class="form-label">
                                    SubResource Name<span id="alert">*</span>
                                </label>
                                <input class="form-control m-input" type="text" value="<?=isset($subresource_id) ? $edit_data->subresource_name : '';?>" id="example-email-input" name="subresource_name" required="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="subresource_image" class="form-label">
                                    SubResource Image
                                </label>
                                <input class="form-control m-input" type="file" id="subresource_image" name="subresource_image" onchange="readImageUploadQues(this);">
                            </div>
                        </div>
                        <div class="row col-md-12">
                            <div class="form-group m-form__group col-md-6">
                                <?php 
                                    $subResImage = $edit_data->subresource_image;
                                    $subResImagePath = MAIN_UPLOAD_PATH . $subResImage;
                                    if ($subResImage && file_exists($subResImagePath)) : ?>
                                
                                    <a href="<?= site_url() . $subResImagePath ?>" target="_blank"><img style="height:5rem; width:9rem; border:1px solid grey;" src="<?= site_url() . MAIN_UPLOAD_PATH . $subResImagePath ?>"></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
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
            <table class="m-datatable" id="html_table" width="100%">
                <thead>
                    <tr>
                        <th>
                            Subresource ID
                        </th>
                        <th>
                            Sub Resource
                        </th>
                        <th>
                            Sub Resource Image
                        </th>
                        <th>
                            <?=$dylabels->resource_label;?>
                        </th>
                        <th>
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($subresource_list !=''){
                            foreach ($subresource_list as $key => $value) {
                            $subresource_image = $value->subresource_image;
                    ?>
                    <tr>
                        <td>
                            <?=$value->subresource_id;?>
                        </td>
                        <td>
                            <?=$value->subresource_name;?>
                        </td>
                        <td>
                            <?php
                                $subresource_namePath = MAIN_UPLOAD_PATH . $subresource_image;
                                if ($subresource_image && file_exists($subresource_namePath)) : ?>
                                    <div style="position: relative;">
                                        <a href="<?= site_url() . $subresource_namePath ?>" target="_blank"><img style="height:5rem; width:9rem; border:1px solid grey;" src="<?= site_url() . MAIN_UPLOAD_PATH . $value->subresource_image ?>"></a>
                                    </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?=$value->location_name;?>
                        </td>
                        <td>
                            <a href="<?=site_url();?>admin/subresource/list/<?=$value->resource_id;?>?id=<?=$value->subresource_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/subresource/delete/<?=$value->subresource_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>
<!-- <script type="text/javascript">
    function readImageUploadQues(this){
        alert(123)
    }
</script> -->