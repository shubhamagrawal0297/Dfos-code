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
        margin-top: 15px;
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
                                Grid Setting
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/dashboard/grid/add');?>" id="grid_form" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="grid_id" id="grid_id" value="<?=$grid['grid_id']?>">
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <div class="row col-md-12" style="margin-top: 10px;">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <label for="example-text-input" class="form-label">
                                            Grid Name <span class="required-star">*</span>
                                        </label>
                                        <input type="text" name="name" value="<?=$grid['name']?>" id="name" class="form-control" id="name">
                                    </div>
                                </div>
                            </div>
                            <div class="row col-md-12" style="margin-top: 10px;">
                                <?php if($user_role == 2 || $user_role == 1) { ?>
                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                              Site <span class="required-star">*</span>
                                            </label>
                                            <select class="form-control m-select2" id="siteList_user" name="site_id">
                                                <option value="">---Select Site---</option>
                                                <?php
                                                $site_list = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$company_id);
                                                foreach ($site_list as $key => $value) {?>
                                                <option value="<?=$value->site_id;?>"  <?=isset($grid['site_id']) && $grid['site_id'] == $value->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php }else{ ?>
                                    <input type="hidden" name="site_id" value="<?=$SITE_ID;?>">
                                <?php } ?>
                                <?php if($user_role == 2 || $user_role == 1 || $user_role == 4) { ?>
                                <div class="col-md-6">
                                    <div class="form-group m-form__group row" id="plantListDiv">
                                        <label for="example-text-input" class="form-label">
                                          Plant <span class="required-star">*</span>
                                        </label>
                                        <select class="form-control m-select2" id="plantList_user" name="plant_id">
                                        </select>
                                    </div>
                                </div>
                                <?php }else{ ?>
                                  <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                                <?php } ?>
                            </div>
                            <div class="row col-md-12" style="margin-top: 10px;">
                                <div class="col-md-6">
                                    <div class="form-group m-form__group row">
                                        <label  class="form-label">Rows <span class="required-star">*</span></label>
                                        <input class="form-control m-input" type="text" name="num_rows" value="<?=$grid['num_rows']?>" id="num_rows" placeholder="row">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group m-form__group row">
                                        <label  class="form-label">Columns <span class="required-star">*</span></label>
                                        <input class="form-control m-input" type="text" name="num_cols" value="<?=$grid['num_cols']?>" id="num_cols" placeholder="columns">
                                    </div>
                                </div>
                            </div> 
                            <div class="row col-md-12" style="margin-top: 10px;">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <label  class="form-label">
                                            Images <span class="required-star">*</span>
                                        </label>
                                      
                                        <input class="form-control m-input" type="file" accept="image/*" name="images[]" id="gallery-photo-add" placeholder="Select Images" multiple >
                                        <?php
                                            if(!empty($hazard_data->picture)){
                                                $hazard_picture = site_url().IMAGES_UPLOAD_DISPLAY_PATH."raasta/hazard/".$hazard_data->picture;
                                            }
                                        ?>
                                        <div class="gallery"></div>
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
                    <?php if(!empty($grid_list)) :  $i = 1; ?>
                    <?php foreach ($grid_list as $key => $row): ?>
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
                            <a href="<?=site_url();?>admin/dashboard/grid/delete/<?=$row['grid_id'];?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>&nbsp;
                            <a href="<?=site_url();?>admin/dashboard/grid/edit?grid_id=<?=$row['grid_id'];?>" id="editBtn"><i class="flaticon-edit-1 editIcon"></i></a>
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
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    
</script>
<script type="text/javascript">
    $('#siteList_user').select2({
        placeholder:"Select Site"
    });  
    $('#plantList_user').select2({
        placeholder:"Select Plant"
    }); 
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
    $('#siteList_user').on('change', function() {
        var site_id = $(this).val();
        var grid_id = $("#grid_id").val();
        getPlantList_Checksheet(site_id,grid_id);
    }).trigger("change");

    $('#plantList_user').on('change', function(){
        // var plant_id = $(this).val();
        // var site_id = $('#siteList_user').find(":selected").val();
        // checkGridList(site_id,plant_id);
    });
    
    function getPlantList_Checksheet(site_id,grid_id)
    {
        $.ajax({
            url : site_url+"admin/settings/image/ImagesController/plantListAjax",
            type : 'GET',
            data : {site_id:site_id,grid_id:grid_id},
            timeout: 10000,
            success : function(data) { 
                $('#plantList_user').find('option').remove(); 
                $('#plantList_user').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $('#plantList_user').append($("<option></option>").attr("value",value.plant_id).text(value.plant_name));
                    });

                    if(typeof plant_id !='undefined'){
                        $('#plantList_user option[value="'+plant_id+'"]').attr("selected","selected");
                    }
                }
            },
            error : function(request,error)
            {
                alert("Request: "+JSON.stringify(request));
            }
        });
    }
    function checkGridList(site_id,plant_id){
        $.ajax({
            url : site_url+"admin/settings/image/ImagesController/GridListAjax",
            type : 'GET',
            data : {site_id:site_id,plant_id:plant_id},
            // timeout: 10000,
            success : function(data) {  
                if(data && data != '' && data !='false')
                {
                    var data = JSON.parse(data);
                    $("#grid_id").val(data['grid_id']);
                    $("#name").val(data['name']);
                    $("#num_cols").val(data['num_cols']);
                    $("#num_rows").val(data['num_rows']);
                }
            },
            // error : function(request,error)
            // {
            //     alert("Request: "+JSON.stringify(request));
            // }
        });
    }

</script>
<script type="text/javascript">
  $(function() {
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