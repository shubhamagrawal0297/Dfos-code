<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
?>
<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    span.removeURL {
        margin-top: 18px;
        display: inline-block;
        cursor: pointer;
    }

    .removeURL i {
        font-size: 20px;
    }

    .checkbox {
        width: 150px
    }

    .back-btn {
        float: right;
        margin-top: 15px;
    }

    .tab-button {
        cursor: pointer;
        background-color: transparent;
        color: #0056b3 !important;
        border: 2px solid #0056b3;
        padding: 10px 20px;
        margin-right: 10px;
        font-size: 14px;
        position: relative;
        top: 20px;
        border-radius: 5px;
    }

    .tab-button.active {
        background-color: #0056b3;
        border: 2px solid #0056b3;
        color: white !important;
    }

    .tab-button:hover {
        text-decoration: none;
    }
    /*.tab-button:hover {
        background-color: #0056b3;
        border: 2px solid #0056b3;  
        color: white;
    }*/
</style>

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <!-- <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                <?= !empty($module_data) ? $module_data->module_name . ' /' : ''; ?> Module URL
                            </h3> -->
                            <div class="tab-buttons">
                                <a href="<?= site_url(); ?>admin/module/url?module_id=<?= $module_id ?>" class="tab-button <?= ($screen_type == 'module_url') ? 'active' : '' ?>" id="dashboard-report">Dashboard Report</a>
                                <a href="<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button?module_id=<?= $module_id ?>" class="tab-button" id="ttm-dynamic-button">Task To Me Dynamic Button</a>
                            </div>
                        </div>
                    </div>
                    <span>
                        <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-dark back-btn">Back</a>
                    </span>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/module/url/store" id="module_url_forms" enctype="multipart/form-data">

                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

                    <div class="m-portlet__body">
                        <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                        <?php
                        if (isset($edit_data) && count($edit_data) > 0) {

                            foreach ($edit_data as $key => $value) { ?>
                                <div class="row urlSection">
                                    <div class="form-group col-md-2 ml-5">
                                        <label for="title" class="form-label">
                                            Title
                                        </label>
                                        <input class="form-control m-input" type="text" value="<?= $edit_data ? $value->title : ''; ?>" name="title[]" required="" placeholder="Enter Title">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="url" class="form-label">
                                            Dashboard URL
                                        </label>
                                        <input class="form-control m-input" type="url" value="<?= $edit_data ? $value->url : ''; ?>" name="url[]" placeholder="Enter Dashboard Url" required="">
                                    </div>

                                    <div class="form-group col-md-1">
                                        <label for="title" class="form-label">
                                            Height
                                        </label>
                                        <input class="form-control m-input" type="text" value="<?= $edit_data ? $value->height : ''; ?>" name="height[]" required="" placeholder="Enter Height in numbers">
                                    </div>
                                    <!-- @maulik@16012025 ## module dashboard width add-->
                                    <div class="form-group col-md-1">
                                        <label for="title" class="form-label">
                                            Width
                                        </label>
                                        <input class="form-control m-input" type="text" value="<?= $edit_data ? $value->width : ''; ?>" name="width[]" required="" placeholder="Enter Width in numbers">
                                    </div>
                                    <!-- end@maulik -->
                                    <div class="form-group col-md-3" style="display:inline-flex;">
                                        <!-- <label for="url" class="form-label"><br/></label> -->
                                        <div class="checkbox mt-5">
                                            <label><input type="checkbox" name="disp_status[<?= $key; ?>]" value="1" <?= !empty($edit_data) && $value->url_status == '1' ? 'checked' : ''; ?>> Display in Web</label>
                                        </div>&nbsp;&nbsp;
                                        <div class="checkbox mt-5">
                                            <label><input type="checkbox" name="disp_new_tab[<?= $key; ?>]" value="1" <?= !empty($edit_data) && $value->disp_new_tab == '1' ? 'checked' : ''; ?>>Display in New Tab</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-1" style="margin-top:1.5rem;">

                                        <span class="removeURL" data-rel="<?= $value->modules_url_id ?>"><i class="fa fa-trash"></i></span>
                                    </div>
                                    <input type="hidden" value="<?= $key; ?>" name="row_length">
                                    <!-- @maulik@16-07-2024 - add hidden field value of modules_url_id -->
                                    <input type="hidden" name="modules_url_id[]" value="<?= $value->modules_url_id; ?>">
                                    <!-- end@maulik -->
                                </div>
                            <?php
                            }
                        } else { ?>
                            <div class="row urlSection">
                                <div class="form-group col-md-2 ml-5">
                                    <label for="title" class="form-label">
                                        Title
                                    </label>
                                    <input class="form-control m-input" type="text" value="" name="title[]" required="" placeholder="Enter Title">
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="url" class="form-label">
                                        Dashboard URL
                                    </label>
                                    <input class="form-control m-input" id="url_dash" type="url" value="" name="url[]" placeholder="Enter Dashboard Url" required="">
                                </div>

                                <div class="form-group col-md-1">
                                    <label for="title" class="form-label">
                                        Height
                                    </label>
                                    <input class="form-control m-input" type="text" value="" name="height[]" required="" placeholder="Enter Height in numbers">
                                </div>
                                 <!-- @maulik@16012025 ## module dashboard width add-->
                                 <div class="form-group col-md-1">
                                    <label for="title" class="form-label">
                                        Width
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?= $edit_data ? $value->width : ''; ?>" name="width[]" required="" placeholder="Enter Width in numbers">
                                </div>
                                <!-- end@maulik -->
                                <div class="form-group col-md-3" style="display:inline-flex;">
                                    <div class="checkbox mt-4">
                                        <label><input type="checkbox" name="disp_status[]" value="1" > Display in Web</label>
                                    </div>&nbsp;&nbsp;
                                    <div class="checkbox mt-4">
                                        <label><input type="checkbox" name="disp_new_tab[]" value="1">&nbsp;Display in New Tab</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-1">
                                    <span class="removeURL"><i class="fa fa-trash"></i></span>
                                </div>
                                <input type="hidden" value="0" name="row_length">
                                <!-- @maulik@16-07-2024 - add hidden field value of modules_url_id -->
                                <input type="hidden" name="modules_url_id[]" value="">
                                <!-- end@maulik -->
                            </div>
                        <?php
                        } ?>
                        <div class="btn btn-primary addURL ml-5 mt-5">
                            Add new
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?= site_url(); ?>admin/module/new/list" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $(document).ready(function() {
        // $('.tab-button').click(function() {
        //     // Remove 'active' class from all buttons
        //     $('.tab-button').removeClass('active');

        //     // Add 'active' class to the clicked button
        //     $(this).addClass('active');
        // });

        // on form submit
        $("#module_url_forms").on('submit', function() {
            // to each unchecked checkbox
            $(this + 'input[type=checkbox]:not(:checked)').each(function() {
                // set value 0 and check it
                $(this).attr('checked', true).val(0);
                alert("submited...");
            });

        })
    });
    $(document).on('click', '.addURL', function() {
        var lastDiv = $('.urlSection:last');
        var newDiv = lastDiv.clone();
        var last_row_count = parseInt(newDiv.find('input[name=row_length]').val());
        var row_count = last_row_count + 1;
        newDiv.find('input[name=row_length]').val(row_count);
        newDiv.find('input[name=row_length]').val(row_count);
        newDiv.find(':text').val('');
        newDiv.find('#url_dash').val('');
        newDiv.find(':checkbox').prop('checked', false);
        newDiv.find("input[name='disp_status[" + last_row_count + "]']").attr('name', 'disp_status[' + row_count + ']').prop('checked', true);
      //  newDiv.find("input[name='disp_new_tab[" + last_row_count + "]']").attr('name', 'disp_new_tab[' + row_count + ']');
        // @maulik@16072024 replace values
        newDiv.find("input[name='url[]']").val('');
        newDiv.find("input[name='modules_url_id[]']").val('');
        // end
        newDiv.find('.removeURL').removeAttr('data-rel');
        lastDiv.after(newDiv);
    });
    $(document).on('click', '.removeURL', function() {
        var id = $(this).attr("data-rel");
        // alert(id)
        // if($('.urlSection').length > 1){
        if (typeof id != 'undefined') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parents('.urlSection').remove();
                $.ajax({
                    type: 'get',
                    url: site_url + "admin/module/ModuleController/ModuleURLDelete",
                    data: {
                        id: id
                    },
                    success: function(data) {
                        // window.location.reload(); // @maulik@25-07-2024 - prevent page reload after removing current row
                    }
                });
            } else {
                return false;
            }
        } else {
            $(this).parents('.urlSection').remove();
        }
        // }
    });
</script>