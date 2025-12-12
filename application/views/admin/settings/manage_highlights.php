<!-- #@mitesh@11122025#DashboardHighlights -->
<?php $this->load->view("layout/header"); ?>
<style>
    .hide_btn{
        margin-top:34px;
    }
    .hide_btn input{
        vertical-align: middle;
    }
    #sample_1_filter input[type="search"] {
        border: 1px solid #d1d5db !important;
    }

    #sample_1_filter {
        margin-bottom: 20px;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width: 100%;">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Highlights
                    </h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/settings/save_highlights" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="id" value="<?= !empty($edit_data) ? $edit_data->id : '' ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="title" class="form-label">Title</label>
                                <input class="form-control m-input" type="text" value="<?= !empty($edit_data) ? $edit_data->title : '' ?>" name="title" placeholder="Enter Title" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="description" class="form-label">Description</label>
                                <input class="form-control m-input" type="text" value="<?= !empty($edit_data) ? $edit_data->description : '' ?>" name="description" placeholder="Enter Description" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="text_color" class="form-label">Text Color</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color"
                                        value="<?= !empty($edit_data) ? $edit_data->text_color : '#000000' ?>"
                                        id="color_picker">

                                    <input class="form-control m-input" type="text"
                                        value="<?= !empty($edit_data) ? $edit_data->text_color : '' ?>"
                                        name="text_color" id="color_text" placeholder="Enter #HEX code" required="">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="image" class="form-label">Background Image</label>
                                <input class="form-control m-input" type="file" name="background_image">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="button_title" class="form-label">Button Title</label>
                                <input class="form-control m-input" type="text" value="<?= !empty($edit_data) ? $edit_data->button_title : '' ?>" name="button_title" placeholder="Enter button title" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="button_title" class="form-label">Button URL</label>
                                <input class="form-control m-input" type="text" value="<?= !empty($edit_data) ? $edit_data->button_url : '' ?>" name="button_url" placeholder="Enter button URL" required="">
                            </div>
                        </div>
                        <div class="col-md-2 hide_btn">
                            <div class="form-group">
                                <label class="form-label">Show Button</label>
                                <input type="checkbox" name="button_status" value="1" <?= !empty($edit_data) && $edit_data->button_status==1 ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <div class="col-md-2 hide_btn">
                            <div class="form-group">
                                <label class="form-label">Show Highlights</label>
                                <input type="checkbox" name="status" value="1" <?= !empty($edit_data) && $edit_data->status ? 'checked' : '' ?>>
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
                                <a href="<?= site_url(); ?>admin/settings/manage_highlights" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body ">
            <table class="table-bordered display hidden" id="sample_1" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Title Text</th>
                        <th>Description</th>
                        <th>Text Color</th>
                        <th>Backround Image</th>
                        <th>Button Text</th>
                        <th>Button URL</th>
                        <th class="text-center">Show Button</th>
                        <th class="text-center">Show Highlights</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $data) :
                    ?>
                        <tr>
                            <td><?= $data->title ?></td>
                            <td><?= $data->description ?></td>
                            <td><?= $data->text_color ?></td>
                            <td><img width="30" class="" onclick="showDetails('<?= site_url(IMAGES_UPLOAD_DISPLAY_PATH."dashboard_highlights/".$data->background_image) ?>')"  src='<?= site_url(IMAGES_UPLOAD_DISPLAY_PATH."dashboard_highlights/".$data->background_image) ?>'></td>
                            <td><?= $data->button_title ?></td>
                            <td><?= $data->button_url ?></td>
                            <td class="text-center">
                                <span class="toggle-status badge <?= $data->button_status == 1 ? 'bg-success' : 'bg-danger' ?> text-white"
                                    data-id="<?= $data->id ?>"
                                    data-field="button_status"
                                    style="cursor:pointer;">
                                    <?= $data->button_status == 1 ? 'Yes' : 'No' ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="toggle-status badge <?= $data->status == 1 ? 'bg-success' : 'bg-danger' ?> text-white"
                                    data-id="<?= $data->id ?>"
                                    data-field="status"
                                    style="cursor:pointer;">
                                    <?= $data->status == 1 ? 'Yes' : 'No' ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="<?= site_url('admin/settings/highlights/edit/'.$data->id) ?>"><i class="fa fa-pencil text-success"></i></a>
                                <a onclick="showSweetAlert('<?= site_url('admin/settings/highlights/delete/'.$data->id) ?>')" href="javascript:void(0)" class="ml-2"><i class="fa fa-trash text-danger"></i></a>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>


</div>

<?php $this->load->view("layout/footer"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view("layout/image_preview"); ?>
<script>
    $('#color_picker').on('input', function () {
        $('#color_text').val($(this).val());
    });

    $('#color_text').on('input', function () {
        $('#color_picker').val($(this).val());
    });

    $('#sample_1').dataTable({
        // ordering: false, // Disable sorting for all columns
        order: [],
        dom: 'frtlip',
        scrollX: true,
        language: {
            search: '<img src="' + site_url + 'assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            searchPlaceholder: "Search",
            lengthMenu: '_MENU_ items per page',
            info: '_START_ - _END_ of _TOTAL_ items',
        },
    });

    $(document).on("click", ".toggle-status", function () {
        let el = $(this);
        let id = el.data("id");
        let field = el.data("field");

        $.ajax({
            url: "<?= site_url('admin/settings/highlights/toggle-status') ?>",
            type: "POST",
            data: { id: id, field: field },
            success: function (response) {
                response = JSON.parse(response);

                if (response.status) {
                    if (response.new_value == 1) {
                        el.removeClass('bg-danger').addClass('bg-success').text('Yes');
                    } else {
                        el.removeClass('bg-success').addClass('bg-danger').text('No');
                    }
                }
            }
        });
    });

</script>
<!-- end -->