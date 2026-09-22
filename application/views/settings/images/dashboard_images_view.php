<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata('is_user_logged_in')['PLANT_ID'];
$this->load->view("layout/header");
?>
<style type="text/css">
    div.gallery > img{
        padding-left: 15px !important;
        width: 120px !important;
        margin-top: 15px;
    }
    button.delete_all_link{
        margin-bottom: 10px !important;
    }
    ._table th, ._table td{
        padding: 0px !important;
        border: 1px solid #f4f5f8 !important;
    }
</style>
<div class="m-content">
   <!--  <div class="row">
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
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/dashboard/images/add');?>" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="m-portlet__body">
                        <input type="hidden" name="grid_id" value="<?=$grid->grid_id;?>" >
                        <div class="form-group m-form__group row">
                            <div class="col-md-12">
                                <label  class="form-label">
                                    Images <span class="required-star">*</span>
                                </label>
                                <input class="form-control m-input" type="file" name="images[]" id="gallery-photo-add" placeholder="Select Images" multiple >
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
    </div> -->
    <?php if(!empty($grid)) : ?>
    <div class="row">
        <div class="col-md-12  col-sm-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__body">
                    <div class="table-responsive">
                        <table class="_table" cellpadding="0" cellspacing="0">
                            <?php for ($j = 1; $j <= $grid->num_rows; $j++) : ?>
                            <tr>
                                <?php for ($i = 1; $i <= $grid->num_cols; $i++) : ?>
                                <td>
                                    <?php $img = $this->image_model->getGridWiseImages($i.'_'.$j,$grid->site_id,$grid->plant_id); 
                                    if(!empty($img)){
                                        $_img_src = (!empty($img['image_name']) ? $img['image_name'] : '');
                                    }else{
                                        $_img_src = '';
                                    }
                                    ?>
                                    <a href="javascript:void(0)">
                                        <img src="<?=$_img_src;?>"  class="img_cont" title="<?=$img['name'];?>" onclick="functionSetAera('<?=$i."_".$j;?>')" width="120px">
                                    </a>
                                    <div class="modal fade" id="aera_model_<?=$i.'_'.$j;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Assign Area</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <select class="form-control" id="dept_id_<?=$i.'_'.$j;?>">
                                                            <option value="">Select Area</option>
                                                            <?php if (!empty($department_list)) : ?>
                                                                <?php foreach ($department_list as $dd_key => $dd_row) : ?>
                                                                    <option value="<?=$dd_row->department_id?>" <?=(!empty($img['department_id']) && $img['department_id'] == $dd_row->department_id ? 'selected' : '');?> ><?=$dd_row->department_name?></option>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </select>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" onclick='assignDepartment("<?=$i.'_'.$j;?>","<?=$img['image_id'];?>")' class="btn btn-primary">Assign Area</button>
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <?php endfor; ?>
                            </tr>
                            <?php endfor; ?>
                        </table>
                    </div>
                   
                </div>
            </div>
        </div>
    </div>
    <?php endif;?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <button class="btn btn-danger delete_all_link" id="delete_all_link">Delete Records</button>
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll" form="form2" style="width: 20px;height: 20px;" /></th>
                        <th>Image ID</th>
                        <th>Image Thumbnail</th>
                        <th>Image Name</th>
                        <th>Plant Name</th>
                        <th>Assign</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($images)) : $i = 1; ?>
                    <?php foreach ($images as $key => $row) : ?>
                    <tr>
                        <td> 
                            <input name="mpm_asset_ids[]" type="checkbox" value="<?=$row['image_id'];?>" class="small-chk" form="form2" style="width: 20px;height: 20px;margin-left: 6px;">
                        </td>
                        <td><?=$i++;?></td>
                        <td>
                            <a href="javascript:void(0)" onclick="function_preview('<?=$row['image_id'];?>')" ><img src="<?=$row['image_name'];?>" id="imageresource_<?=$row['image_id'];?>" width="40px" style="padding-left: 15px;" ></a>
                            
                            <div class="modal fade" id="imagemodal_<?=$row['image_id'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body text-center">
                                            <img src="" id="imagepreview_<?=$row['image_id'];?>" style="width: 400px; height: 264px;" >
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                            <td><?=$row['name']?></td>
                        <td>
                            <?php $plant = $this->Sitefunction->getIdWiseData("plants","plant_id",$row['plant_id']); ?><?=(!empty($plant->plant_name) ? $plant->plant_name : '');?>
                        </td>
                        <td>
                            <select class="form-control" onchange="myFunction(this,'<?=$row["image_id"];?>')" id="dept_id" style="width: 300px;">
                                <option value="">Select Area</option>
                                <?php if (!empty($department_list)) : ?>
                                    <?php foreach ($department_list as $d_key => $dap_row) : ?>
                                        <option value="<?=$dap_row->department_id?>" <?=(!empty($row['department_id']) && $row['department_id'] == $dap_row->department_id ? 'selected' : '');?> ><?=$dap_row->department_name?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                        <td>
                            <a href="<?=site_url();?>admin/dashboard/images/delete/<?=$row['image_id'];?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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
     var oTable = $('#sample_1').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        buttons: [
            {extend: 'csv', text: 'Export to Csv'}  //'csv'
        ],
    }); 

    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            "paging": false,
            buttons: [
                {extend: 'csv', text: 'Export to Csv'}  //'csv'
            ],
        });
    });

    var allPages = oTable.fnGetNodes();
    $('#selectAll').click(function () {
        if ($(this).hasClass('allChecked')) {
            $(allPages).find('input[type="checkbox"]').prop('checked', false);
            $(".checker > span").removeClass("checked");
        } else {
            $(allPages).find('input[type="checkbox"]').prop('checked', true);
            $(".checker > span").addClass("checked");
        }
        $(this).toggleClass('allChecked');
    });
    function function_preview(img_id){
        $('#imagepreview_'+img_id).attr('src', $('#imageresource_'+img_id).attr('src')); 
        $('#imagemodal_'+img_id).modal('show');
    }
    $(document).on("click", ".delete_all_link", function (e) {
        $(".delete_all_link").attr("disabled", "disabled");
        e.preventDefault();

        var searchIDs = [];
        $("#sample_1 tbody input[class='small-chk']:checked").each(function () {
            searchIDs.push($(this).val());
        });
        if (searchIDs.length > 0) {
            var ids = searchIDs.join();
            if(confirm("Are you sure you want to delete selected records?")){

                var csrf_token = '<?=$this->security->get_csrf_hash();?>';

                    $.ajax({
                        url : site_url+"admin/settings/image/ImagesController/deletedMultipleAjax",
                        type: 'POST',
                        data: {action: 'delete_all', ids: ids,'csrf_token':csrf_token},
                        success: function (r) {
                            var data = JSON.parse(r);
                            if(data.status == 200){
                                Swal.fire("Success!", "Records deleted Successfully.", "success");
                                location.reload();
                            }
                        },
                    });
                }else {
                     $(".delete_all_link").removeAttr("disabled");
                }
               
        } else {
            Swal.fire("","Please select the checkboxes to delete records!","error");
            $('.all_select').prop('indeterminate', false);
            $(".delete_all_link").removeAttr("disabled");
        }
    });
</script>
<script type="text/javascript">
    function functionSetAera(name){
        $('#aera_model_'+name).modal('show');
    }
</script>
<script type="text/javascript">
function myFunction(data,img_id){
    var dept_id = $(data).val();
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    $.ajax({
        url : site_url+"admin/settings/image/ImagesController/imagesDepartmentAjax",
        type : 'POST',
        data : {dept_id:dept_id,img_id:img_id,'csrf_token':csrf_token},
        success : function(data) { 
            var data = JSON.parse(data);
            if(data.status == 200){
                Swal.fire("Success!", "Image Assign to Department Successfully.", "success");
                location.reload();
            }
        },
    });
}
function assignDepartment(name,img_id){
    var ids = "#dept_id_"+name;
    var dept_id = $(ids+' :selected').val();

    // var dept_id = $(ids).find("option:selected").val();

    var csrf_token = '<?=$this->security->get_csrf_hash();?>';

    $.ajax({
        url : site_url+"admin/settings/image/ImagesController/imagesDepartmentAjax",
        type : 'POST',
        data : {dept_id:dept_id,img_id:img_id,'csrf_token':csrf_token},
        success : function(data) { 
            var data = JSON.parse(data);
            if(data.status == 200){
                Swal.fire("Success!", "Image Assign to Department Successfully.", "success");
                location.reload();
            }
        },
    });
}
</script>
<script type="text/javascript">
  $(function() {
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
