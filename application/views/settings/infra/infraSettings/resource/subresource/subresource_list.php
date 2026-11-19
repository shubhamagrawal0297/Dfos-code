<?php 
    $this->load->view("layout/header");
    $dylabels = $this->Sitefunction->getDynamicLables();
?>
<style>
    #sample_1 > thead, #sample_2 > thead{ background-color: #fff;}
    div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table.dataTable.no-footer { border-bottom: none !important;}
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @bhavesh -->
    <?php $this->load->view('settings/infra/infraSettings/location/location_sub_menu'); ?>
    <!-- End Sub header @bhavesh -->

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Bulk Sub Resource Upload</h3>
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
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" id="location_csv_form" method="post" action="<?=site_url();?>admin/subresource/csv/store" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <input class="form-control m-input" type="file" accept=".csv" value="" name="subresource_csv_file" placeholder="Upload Department" required="" style="margin-bottom:10px;">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="ml-3 mb-3">
                            <button type="button" onclick="window.location.href='<?=site_url();?>sample_csv/subresource_sample.csv'" download="" class="btn btn-secondary downloadBtn"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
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
                                <button type="button" onclick="window.location.href='<?=site_url();?>admin/subresource/list/<?=$resource_id;?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">SubResouce Add</h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/subresource/store" enctype="multipart/form-data">
                <?php if(isset($subresource_id)) { ?>
                    <input type="hidden" name="id" value="<?=$subresource_id;?>">
                <?php } ?>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">SubResource Name<span id="alert">*</span></label>
                                <input class="form-control m-input" type="text" value="<?=isset($subresource_id) ? $edit_data->subresource_name : '';?>" id="example-email-input" name="subresource_name" required="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">SubResource Image</label>
                                <input class="form-control m-input" type="file" id="subresource_image" name="subresource_image" onchange="readImageUploadQues(this);">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <?php 
                                    $subResImage = $edit_data->subresource_image;
                                    $subResImagePath = MAIN_UPLOAD_PATH . $subResImage;
                                    if ($subResImage && file_exists($subResImagePath)) : ?>
                                
                                    <a href="<?= site_url() . $subResImagePath ?>" target="_blank" rel="noopener noreferrer"><img style="height:5rem; width:9rem; border:1px solid grey;" src="<?= site_url() . MAIN_UPLOAD_PATH . $subResImagePath ?>"></a>
                                <?php endif; ?>
                            </div>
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
                                <button type="button" onclick="window.location.href='<?=site_url();?>admin/subresource/list/<?=$resource_id;?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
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
                        $subresource_image = $value->subresource_image;?>
                    <tr>
                        <td><?=$value->subresource_id;?></td>
                        <td><?=$value->subresource_name;?></td>
                        <td>
                        <?php
                            $subresource_namePath = MAIN_UPLOAD_PATH . $subresource_image;
                            if ($subresource_image && file_exists($subresource_namePath)) : ?>
                                <div style="position: relative;">
                                    <a href="<?= site_url() . $subresource_namePath ?>" target="_blank" rel="noopener noreferrer"><img style="height:5rem; width:9rem; border:1px solid grey;" src="<?= site_url() . MAIN_UPLOAD_PATH . $value->subresource_image ?>"></a>
                                </div>
                        <?php endif; ?>
                        </td>
                        <td><?=$value->location_name;?></td>
                        <td>
                            <div class="dropdown">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="<?=site_url();?>admin/subresource/list/<?=$value->resource_id;?>?id=<?=$value->subresource_id;?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                    <a class="dropdown-item" href="<?=site_url();?>admin/subresource/delete/<?=$value->subresource_id;?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php }
                } ?>
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<!-- <script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script> -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#sample_1').dataTable({
            "bSort":false,
            "ordering": false,
            dom: 'fBrtlip',
            order: [],
            buttons: [
                //'excel'
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            aoColumnDefs: [{
                bSortable: false,
                aTargets: [-1]
            }]
        });
    });
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
