<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
    .deleteIcon,.editIcon{
        color: #93a2dd;
    }
    a#editBtn:hover{
        text-decoration: none;
    }
    div.gallery > img{
        padding-left: 15px !important;
        width: 120px !important;
    }
    input[type="file"]{
        direction: inherit;
        width: 100%;
        border: 1px solid #ced4da;
        color: inherit;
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
                                Resource Grid Setting
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/dashboard/grid/resource/add');?>" id="grid_form" enctype="multipart/form-data">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="grid_id" id="grid_id" value="<?=$resource_grid['grid_id']?>">
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <div class="row col-md-12" style="margin-top: 20px;">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <label for="example-text-input" class="form-label">
                                            Plant Grid <span class="required-star">*</span>
                                        </label>
                                        <select class="form-control" name="plant_grid_id" id="plant_grid_id">
                                            <option value="">Select Plant Grid</option>
                                            <?php if(!empty($plant_grid)) : ?>
                                            <?php foreach ($plant_grid as $key => $row) : ?>
                                                <option value="<?=$row['grid_id']?>" <?=(!empty($resource_grid['plant_grid_id']) && $resource_grid['plant_grid_id'] == $row['grid_id'] ? 'selected' : '');?> ><?=$row['name'];?></option>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row col-md-12" style="margin-top: 20px;">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <label for="example-text-input" class="form-label">
                                            Area Grid <span class="required-star">*</span>
                                        </label>
                                        <select class="form-control" name="area_grid_id" id="area_grid_id">
                                            <option value="">Select Area Grid</option>
                                            <?php if(!empty($area_grid)) : ?>
                                            <?php foreach ($area_grid as $a_key => $a_row) : ?>
                                                <option value="<?=$a_row['grid_id']?>" <?=(!empty($resource_grid['area_grid_id']) && $resource_grid['area_grid_id'] == $a_row['grid_id'] ? 'selected' : '');?> ><?=$a_row['name'];?></option>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row col-md-12" style="margin-top: 20px;">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <label for="example-text-input" class="form-label">
                                            Resource <span class="required-star">*</span>
                                        </label>
                                        <select class="form-control" name="resource_id" id="resource_id">
                                            <option value="">Select Resource</option>
                                            <?php if(!empty($resources)) : ?>
                                                <?php foreach ($resources as $r_key => $value) : ?>
                                                    <option value="<?=$value->location_id;?>" <?=(!empty($resource_grid) && $resource_grid['resource_id'] == $value->location_id ? 'selected' : '');?> ><?=$value->location_name;?></option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row col-md-12">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <label  class="form-label">
                                            Images <span class="required-star">*</span>
                                        </label>
                                      
                                        <input class="form-control m-input" type="file" accept="image/*" name="images[]" id="gallery-photo-add" placeholder="Select Images" multiple >
                                        <div class="gallery">
                                        </div>
                                    </div>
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
                        <th>Plant Grid</th>
                        <th>Area Grid</th>
                        <th>Resource</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($grid_data)) :  $i = 1; ?>
                    <?php foreach ($grid_data as $g_key => $g_row): ?>
                    <tr>
                        <td><?=$i++;?></td>
                        <td>
                            <?php $plant = $this->Sitefunction->getIdWiseData("assets_manage_dashboard_grid","grid_id",$g_row->plant_grid_id); ?>
                            <?=(!empty($plant->name) ? $plant->name : '');?>
                        </td>
                        <td>
                            <?php $area = $this->Sitefunction->getIdWiseData("assets_manage_area_grid","grid_id",$g_row->area_grid_id); ?>
                            <?=(!empty($area->name) ? $area->name : '');?>
                        </td>
                        <td>
                            <?php $location = $this->Sitefunction->getIdWiseData("locations","location_id",$g_row->resource_id); ?>
                            <?=(!empty($location->location_name) ? $location->location_name : '');?>
                        </td>
                        <td>
                            <a href="<?=site_url();?>admin/dashboard/grid/resource/delete/<?=$g_row->grid_id;?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><i class="fa fa-trash-o deleteIcon"></i></a>
                            &nbsp;
                            <a href="<?=site_url();?>admin/dashboard/grid/resource?grid_id=<?=$g_row->grid_id;?>" id="editBtn"><i class="flaticon-edit-1 editIcon"></i></a>
                            &nbsp;
                            <a href="<?=site_url('admin/dashboard/grid/resource/images/');?><?=$g_row->grid_id;?>" class="btn btn-primary" title="View Images">View Images</a>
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
            'excel'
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
                'excel'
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
    $('#plant_grid_id').on('change', function(){
        var plant_grid_id = $(this).val();
        checkGridList(plant_grid_id);
    });
    function checkGridList(plant_grid_id){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/ResourceManagementController/AreaGridListAjax",
            type : 'GET',
            data : {plant_grid_id:plant_grid_id},
            timeout: 10000,
            success : function(data) {  
                $('#area_grid_id').find('option').remove(); 
                $('#area_grid_id').append($("<option></option>").attr("value",'').text("Select Area Grid")); 
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $('#area_grid_id').append($("<option></option>").attr("value",value.grid_id).text(value.name));
                    });
                }
            },
            
        });
    } 
    $('#area_grid_id').on('change', function(){
        var area_id = $(this).val();
        getResources(area_id);
    });
    function getResources(area_id){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/ResourceManagementController/resourcesListAjax",
            type : 'GET',
            data : {area_id:area_id},
            timeout: 10000,
            success : function(data) {
                $('#resource_id').find('option').remove(); 
                $('#resource_id').append($("<option></option>").attr("value",'').text("Select Resource")); 
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $('#resource_id').append($("<option></option>").attr("value",value.location_id).text(value.location_name));
                    });
                }
            },
            
        });
    }

</script>
<script type="text/javascript">
  $(function() {
    // Multiple images preview in browser
    var imagesPreview = function(input, placeToInsertImagePreview) {

        if (input.files) {
            var filesAmount = input.files.length;

            for (i = 0; i < filesAmount; i++) {
                var reader = new FileReader();

                reader.onload = function(event) {
                    $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
                }
                reader.readAsDataURL(input.files[i]);
            }
        }

    };

    $('#gallery-photo-add').on('change', function() {
        imagesPreview(this, 'div.gallery');
    });
});
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
