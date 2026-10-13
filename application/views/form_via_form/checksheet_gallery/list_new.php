<?php $this->load->view("layout/header");?>
<style>
    .dt-buttons {
		right: 0px !important;
	}
	table.dataTable.no-footer { border-bottom: none !important; }
</style>
<div class="m-content">
    <div class="row ml-1">
        <a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$checksheet_data->fvf_main_form_id;?>" class="btn btn-white float-left" style="width: 75px;"> Back </a>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
        <div class="m-portlet__head p-4">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Checksheet Gallery : <?=$checksheet_data->fvf_main_form_name;?>
                    </h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/main/checksheet-gallery-store" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="fvf_main_form_id" value="<?=$checksheet_data->fvf_main_form_id;?>">

                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <input class="form-control m-input" type="file" value="" name="gallery_images[]" placeholder="Upload Image" required="" multiple accept="image/*" style="margin-bottom:10px;">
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
                                <a href="<?= site_url(); ?>admin/formviaform/main/checksheet-gallery/<?=$checksheet_data->fvf_main_form_id;?>" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <!--end::Form-->
        </div>
    </div>

    <!-- <div class="row">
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
    </div> -->
    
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
                            <div class="dropdown mt-2">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a title="Delete" class="dropdown-item deleteFile" rel="<?=$value->file_path;?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                </div>
                            </div>
                            <!-- <i class="fa fa-trash-o deleteIcon deleteFile" rel="<?=$value->file_path;?>"></i> -->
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#sample_1').dataTable({
        "bSort":false,
        "ordering": false,
        order: [],
        dom: 'fBrtlip',
        pageLength: 10,
        scrollX: true,
        autoWidth: false, // Disable auto width
        "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
        buttons: [{
			extend: 'excelHtml5',
			text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
			titleAttr: 'Excel',
			exportOptions: {
				columns: ':not(:last-child)', // Export all columns except the last one (Action column)
			}
		}, ],

        // dom: 'Bfrtip',
        // order: [],
        // buttons: [
        //     {extend: 'excel', text: 'Export to Excel'}      //'excel'
        // ],
        // aoColumnDefs: [
        //     {
        //         bSortable: false,
        //         aTargets: [ -1 ]
        //     }
        // ]
    });
    
    $(document).on('click', '.deleteFile', function(e){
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