<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata('is_user_logged_in')['PLANT_ID'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
    div.gallery > img{
        padding-left: 15px !important;
        width: 120px !important;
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
                                Images Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/dashboard/images/add');?>" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <div class="col-md-12" style="padding-left: 0px;padding-right: 0px;">
                                <label  class="form-label">
                                    Grid <span class="required-star">*</span>
                                </label>
                                <select class="form-control" id="grid_id" name="grid_id">
                                    <option value="">Select Grid</option>
                                    <?php if(!empty($grid)) : ?>
                                    <?php foreach ($grid as $key => $row) : ?>
                                        <option value="<?=$row['grid_id']?>"><?=$row['name']?></option>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group m-form__group row">
                            <div class="col-md-12" style="padding-left: 0px;padding-right: 0px;">
                                <label  class="form-label">
                                    Images <span class="required-star">*</span>
                                </label>
                              
                                <input class="form-control m-input" type="file" accept="image/*" name="images[]" id="gallery-photo-add" placeholder="Select Images" multiple >
                                <?php
                                    if(!empty($hazard_data->picture)){
                                        $hazard_picture = site_url().IMAGES_UPLOAD_DISPLAY_PATH."raasta/hazard/".$hazard_data->picture;
                                    }
                                ?>
                                <div class="gallery">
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
                                    <a href="<?=site_url();?>admin/raasta/hazard/list" class="btn btn-secondary"> Cancel</a>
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
                        <th>Grid ID</th>
                        <th>Grid Name</th>
                        <th>Site Name</th>
                        <th>Plant Name</th>
                        <th>Rows</th>
                        <th>Columns</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($grid)) :  $i = 1; ?>
                    <?php foreach ($grid as $key => $row): ?>
                    <tr>
                        <td><?=$i++;?></td>
                        <td><?=$row['name'];?></td>
                        <td>
                            <?php $site = $this->Sitefunction->getIdWiseData("sites","site_id",$row['site_id']); ?>
                            <?=(!empty($site->site_name) ? $site->site_name : '');?>
                        </td>
                        <td>
                            <?php $plant = $this->Sitefunction->getIdWiseData("plants","plant_id",$row['plant_id']); ?>
                            <?=(!empty($plant->plant_name) ? $plant->plant_name : '');?>
                        </td>
                        <td> <?= $row['num_rows']; ?> </td>
                        <td> <?= $row['num_cols']; ?> </td>
                        <td>
                            <!-- <a href="<?=site_url();?>admin/dashboard/grid/images/<?=$row['grid_id'];?>" title="Grid Images"><i class="fa fa-picture-o" aria-hidden="true"></i></a> -->
                            <a href="<?=site_url();?>admin/dashboard/grid/images/<?=$row['grid_id'];?>" class="btn btn-primary" title="View Images">View Images</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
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
    function function_preview(img_id){
        $('#imagepreview_'+img_id).attr('src', $('#imageresource_'+img_id).attr('src')); 
        $('#imagemodal_'+img_id).modal('show');
    }
</script>
<script type="text/javascript">
  $(function() {
    // Multiple images preview in browser
    var imagesPreview = function(input, placeToInsertImagePreview) {

        if (input.files) {
            var filesAmount = input.files.length;

            for (i = 0; i < filesAmount; i++) {
                if(input.files[i] && input.files[i].type.split('/')[0] === 'image'){
                    var reader = new FileReader();

                    reader.onload = function(event) {
                        $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
                    }

                    reader.readAsDataURL(input.files[i]);
                }
            }
        }

    };

    $('#gallery-photo-add').on('change', function() {
        imagesPreview(this, 'div.gallery');
    });
});
</script>