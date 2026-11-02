<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata('is_user_logged_in')['PLANT_ID'];
$this->load->view("layout/header");
?>
<style type="text/css">
    button.delete_all_link{
        /*position: absolute;*/
        margin-bottom: 10px !important;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12  col-sm-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__body">
                    <div class="row">
                        <?php if(!empty($images)) : ?>
                        <?php foreach ($images as $img_key => $img_row) : ?>
                            <div class="col-md-4">
                                <a href="javascript:void(0)" onclick="functionpreview('<?=$img_row['img_id'];?>')">
                                    <img alt="picture" id="srcimg_<?=$img_row['img_id'];?>" src="<?=$img_row['image_name']?>" style="vertical-align:unset;" width="100%">
                                </a> 
                                <div class="modal fade" id="img_pre_<?=$img_row['img_id'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-body text-center">
                                                <img src="" id="image_preview_<?=$img_row['img_id'];?>" style="max-width: 100%; height: 264px;" >
                                            </div> 
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php endif;?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <button class="btn btn-danger delete_all_link" id="delete_all_link">Delete Records</button>
             <?php $this->load->view("layout/flash_messages"); ?>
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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($images)) : $i = 1; ?>
                    <?php foreach ($images as $key => $row) : ?>
                    <tr>
                        <td> 
                            <input name="mpm_asset_ids[]" type="checkbox" value="<?=$row['img_id'];?>" class="small-chk" form="form2" style="width: 20px;height: 20px;margin-left: 6px;">
                        </td>
                        <td><?=$i++;?></td>
                        <td>
                            <a href="javascript:void(0)" onclick="function_preview('<?=$row['img_id'];?>')" ><img src="<?=$row['image_name'];?>" id="imageresource_<?=$row['img_id'];?>" width="40px" style="padding-left: 15px;" ></a>
                            
                            <div class="modal fade" id="imagemodal_<?=$row['img_id'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body text-center">
                                            <img src="" id="imagepreview_<?=$row['img_id'];?>" style="width: 400px; height: 264px;" >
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
                            <a href="<?=site_url();?>admin/dashboard/resource/images/delete/<?=$row['img_id'];?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><i class="fa fa-trash-o deleteIcon"></i></a>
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
            'csv'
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
                'csv'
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
    function functionpreview(img_id){
        $('#image_preview_'+img_id).attr('src', $('#srcimg_'+img_id).attr('src')); 
        $('#img_pre_'+img_id).modal('show');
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
            //@Nilesh@16102026##-Selected image delete uses the shared Digital Twin confirm popup
            showDtConfirmSwal('Delete', 'Are you sure you want to delete selected records?', 'Yes, Delete').then(function(result) {
                if (!result.isConfirmed) {
                    $(".delete_all_link").removeAttr("disabled");
                    return;
                }
                $.ajax({
                    url : site_url+"admin/settings/infra/infraSettings/ResourceManagementController/deletedMultipleAjax",
                    type: 'POST',
                    data: {action: 'delete_all', ids: ids},
                    success: function (r) {
                        var data = JSON.parse(r);
                        if(data.status == 200){
                            Swal.fire("Success!", "Records deleted Successfully.", "success");
                            location.reload();
                        }
                    },
                });
            });
               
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
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
