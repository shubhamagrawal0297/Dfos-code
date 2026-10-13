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
                            <a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$checksheet_data->fvf_main_form_id;?>" class="btn btn-default mb-3" style="margin-top: 12px;color: black;">BACK</a>
                                Checksheet Gallery : <?=$checksheet_data->fvf_main_form_name;?>
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/main/checksheet-gallery-store" enctype="multipart/form-data">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?=$checksheet_data->fvf_main_form_id;?>">
                    <div class="m-portlet__body row" style="padding: 10px 0 0;">
                        <div class="form-group m-form__group col-md-6">
                            <input class="form-control" type="file" value="" name="gallery_images[]" placeholder="Upload Image" required="" style="width: 100%;" multiple accept="image/*">
                        </div>
                        <div class="form-group m-form__group col-md-6 pt-0">
                            <button type="Submit" class="btn btn-success">
                                Upload
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($gallery_images as $key => $value):
                    ?>
                    <tr>
                        <td><?=$value->file_name;?></td>
                        <td><img src="<?=$value->file_url;?>" width="100"></td>
                        <td>
                            <i class="fa fa-trash-o deleteIcon deleteFile" rel="<?=$value->file_path;?>"></i>
                        </td>
                    </tr>
                    <?php
                        endforeach;
                    ?>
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
            {extend: 'excel', text: 'Export to Excel'}      //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    
    $('#sample_1').on('click', '.deleteFile', function(e){
        var name_url = $(this).attr("rel");
        if(typeof name_url !='undefined'){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                var csrf_token = '<?=$this->security->get_csrf_hash();?>';
                $.ajax({
                    type: 'post',
                    url: site_url+"admin/formviaform/main/checksheet-gallery-delete",
                    data: {name_url:name_url},
                    success: function (data) {
                        location.reload();
                    }
                });
            }else{
                return false;
            }  
        }
    });

</script>