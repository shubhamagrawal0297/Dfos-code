<?php $this->load->view("layout/header"); ?>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">

<style type="text/css">
    .form-heading {
        color: #000000;
        padding: 10px;
    }

    .site-form {
        padding-top: 5px !important;
    }

    .enable-checkbox {
        width: 20px;
        height: 20px;
    }

    .action_btn {
        display: initial !important;
        background: rgba(239, 239, 239) !important;
        margin-right: 5px;
    }

    .action_btn>i {
        /* color: #74777b !important; */
        color: #111c31 !important;
    }

    table.dataTable tbody th,
    table.dataTable tbody td {
        padding: 12px 10px !important;
    }

    .editIcon,
    .deleteIcon,
    .qrcodeBtn {
        /* font-size: 16px !important; */
        margin-left: 0px !important;
    }

    #sample_1 tbody td {
        max-width: 400px;
        text-align: left;
    }

    .enableBox {
        display: flex;
        justify-items: center;
        padding-left: 0px;
    }

    /* #proxyDate@maulik10072024 - add option for month and date in proxy date */
    .proxy_options {
        margin-left: 10px;
        margin-top: 3px;
    }

    /* @maulik@19092024 - ##eyeicon */
    .action_btn {
        display: initial !important;
        /* background: rgba(239, 239, 239) !important; */
        background: rgb(255 255 255) !important;
        margin-left: 5px;
    }

    /* end#proxyDate */
</style>

<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="row" style="padding-top: 19px;">
        <div class="col-md-12">
            <h4 style="text-align: center;color: darkblue;float: right;margin-right: 585px;"><?= $mainform_data->fvf_main_form_name; ?><div>
            </h4>
            <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-primary mb-3">Back</a>
            <!-- @maulik@12072024 - proxy date and sku section -->
            <div class="m-portlet m-portlet--tab">
                <h4 class="form-heading">Setup Proxy Date and SKU</h4>
                <form class="" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/setup-infra/store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body site-form">
                        <div class="row" style="margin-top: 20px;">
                            <div class="col-md-10">
                                <div style="display: flex;" class="proxy">
                                    <label><input id="is_fvf_main_proxydate" type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_proxydate" value="1" <?= ($mainform_data->is_fvf_main_proxydate != 0) ? "checked" : ''; ?>> Enable Proxy Date</label>
                                    <div class="proxy_options" id="proxy_options" name="proxy_options" style="<?php if ($mainform_data->is_fvf_main_proxydate == 0) {
                                                                                                                    echo 'display:none;';
                                                                                                                } ?>">
                                        <input type="radio" name="is_enable_proxy" id="is_enable_month" value="1" <?= ($mainform_data->is_fvf_main_proxydate == 1) ? "checked" : ''; ?> style="scale:1.3">&nbsp; Enable Month&nbsp;&nbsp;&nbsp;
                                        <input type="radio" name="is_enable_proxy" id="is_enable_date" value="2" <?= ($mainform_data->is_fvf_main_proxydate == 2) ? "checked" : ''; ?> style="scale:1.3">&nbsp; Enable Date&nbsp;&nbsp;&nbsp;
                                    </div>
                                </div>
                                <input type="text" name="fvf_main_proxydate_question" class="form-control" placeholder="Proxy Date Question" value="<?= $mainform_data->fvf_main_proxydate_question; ?>" style="width: 100%;">
                            </div>

                            <div class="col-md-2 mt-3">
                            </div>
                            <div class="col-md-2 mt-3">
                                <label>SKU Question</label>
                                <input type="text" name="fvf_main_sku_question" class="form-control" placeholder="" value="<?= $mainform_data->fvf_main_sku_question; ?>" style="width: 100%;">
                            </div>
                            <div class="col-md-8 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_sku" value="1" <?= ($mainform_data->is_fvf_main_sku == 1) ? "checked" : ''; ?>> Enable SKU</label>
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="ml-2" name="is_sku_planning" value="1" <?= ($mainform_data->is_sku_planning == 1) ? "checked" : ''; ?>> Enable SKU Model Planning</label>

                                <select class="form-control" name="fvf_main_skus[]" id="sku_ids" multiple="" style="width: 100%">
                                    <option value="">All</option>
                                    <?php foreach ($sku_list as $key => $value) {
                                        $selected = "";
                                        if (in_array($value->materialtype_id, explode(',', $mainform_data->fvf_main_skus))) {
                                            $selected = "selected";
                                        }
                                    ?>
                                        <option value="<?= $value->materialtype_id; ?>" <?= $selected; ?>><?= $value->material_type; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div>
                            <button type="Submit" class="btn btn-success" style="margin-top: 28px;">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- end@maulik -->
            <!-- Site infra section -->
            <div class="m-portlet m-portlet--tab">
                <h4 class="form-heading">Setup Site Infra</h4>
                <form class="" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/setup-infra-new/store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body site-form">
                        <div class="row">
                            <div class="col-md-10">
                                <label class="form-label"><?= $infra_label->site; ?> Name<span id="alert">*</span></label>
                                <select class="form-control" name="fvf_main_sites[]" id="site_ids" multiple="" style="width: 100%">
                                    <?php if ($site_list) { ?>
                                        <option value="">All</option>
                                        <?php foreach ($site_list as $key => $value) {
                                            // if(!in_array($value->site_id, explode(',',$mainform_data->fvf_main_sites))) { 
                                        ?>
                                            <option value="<?= $value->site_id; ?>"><?= $value->site_name; ?></option>
                                            <?php //} 
                                            ?>
                                    <?php }
                                    } ?>
                                </select>
                                <!-- <input class="form-control m-input" type="text" value="" name="fvf_section_name" required=""> -->
                            </div>
                            <div class="col-2 section-name-button">
                                <button type="Submit" class="btn btn-success" style="margin-top: 28px;">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- end -->
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="enableBox">
                <label>Enable Site </label>
                <input type="checkbox" class="enable-checkbox" name="is_fvf_main_site" value="<?= $mainform_data->is_fvf_main_site; ?>" id="enableDisableCheck" <?php if ($mainform_data->is_fvf_main_site == 1) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                } ?> style="margin-left: 5px;" />
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Site Name</th>
                        <th>Plant</th>
                        <th>Action (Delete)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($allAddedSites) {
                        foreach ($allAddedSites as $each) { ?>
                            <tr>
                                <td><?= $each['site_name']; ?></td>
                                <td>
                                    <a href="<?= site_url() . 'admin/formviaform/main/field/setup-infra-new-plant/' . $fvf_main_form_id . '/' . $each['site_id']; ?>" title="Add Plants" class="ml-2"><i class="fa fa-solid fa-plus-square editIcon mt-2"></i></a>
                                    <!-- @maulik@19092024 - ##eyeicon -->
                                    <a href="<?= site_url() . 'admin/formviaform/main/field/setup-infra-new-plant/' . $fvf_main_form_id . '/' . $each['site_id']; ?>" title="View Plants" class="action_btn"><i class="fa fa-eye mt-2" aria-hidden="true" style="font-size: 22px;"></i></a>
                                    <!-- end@maulik -->
                                </td>
                                <td><a href="javascript:void(0);" onclick="deleteInfra(<?= $each['site_id']; ?>)" class="ml-2"><i class="fa fa-trash-o editIcon mt-2"></i></a></td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    var SITEURL = "<?= site_url(); ?>";

    function deleteInfra(id) {
        if (id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: "warning",
                buttons: ["Cancel", "Yes, delete it!"],
            }).then(function(result) {
                if (result) {
                    $.ajax({
                        url: SITEURL + 'admin/formviaform/main/field/setup-infra-new/delete/' + id,
                        type: "POST",
                        data: {
                            fvf_main_field: 'fvf_main_sites',
                            fvf_main_form_id: "<?= $fvf_main_form_id; ?>"
                        },
                        success: function(data) {
                            var result = $.parseJSON(data);
                            if (result.success) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: "Your file has been deleted.",
                                    icon: "success",
                                    allowOutsideClick: false
                                }).then(function() {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Cancelled",
                                    text: "Oops! Something went wrong, please try again :)",
                                    icon: "error"
                                });
                            }
                        }
                    });
                }
            });
        }
    }

    var fvf_main_form_id = "<?= $fvf_main_form_id; ?>";
    $('#enableDisableCheck').on('click', function() {
        this.value = this.checked ? 1 : 0;
        var msg = (this.value == 1) ? 'Enabled' : ' Disabled';
        $.ajax({
            url: SITEURL + 'admin/formviaform/main/field/setup-infra-new/enable-infra',
            type: "POST",
            data: {
                field_name: 'is_fvf_main_site',
                field_value: this.value,
                fvf_main_form_id: fvf_main_form_id
            },
            success: function(data) {
                var result = $.parseJSON(data);
                if (result.success == true) {
                    Swal.fire({
                        title: msg + "!",
                        text: "Successfully " + msg,
                        icon: "success",
                        allowOutsideClick: false
                    }).then(function(result) {
                        if (result.value) {
                            location.reload();
                        }
                    });
                } else {
                    Swal.fire({
                        title: "Cancelled",
                        text: "Oops! Something wrong please try again :)",
                        icon: "error"
                    });
                }
            }
        });
    }).change();

    $("#site_ids").select2({
            closeOnSelect: false
            //placeholder:"Select Site"
        })
        .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
        .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));

    $('#site_ids').on("select2:select", function(e) {
        var data = e.params.data.text;
        if (data == 'All') {
            $("#site_ids > option").prop("selected", "selected");
            $("#site_ids").trigger("change");
        }
    });

    let dataTable;
    $(document).ready(function() {
        $('#sample_1').DataTable().destroy();
        // Initialize DataTable
        dataTable = $('#sample_1').DataTable();
    });
</script>
<?php
// $array_pass['checksheet_sites'] = $mainform_data->fvf_main_sites;
// $array_pass['checksheet_plants'] = $mainform_data->fvf_main_plants;
// $array_pass['checksheet_areas'] = $mainform_data->fvf_main_areas;
// $array_pass['checksheet_lines'] = $mainform_data->fvf_main_lines;
// $array_pass['checksheet_resources'] = $mainform_data->fvf_main_resources;
// $array_pass['checksheet_subresources'] = $mainform_data->fvf_main_subresources;
// $array_pass['is_sub_resource'] = 1;
// $array_pass['is_select_call'] = 0;
// $this->load->view("audit/question/infra_js",$array_pass);
?>
<!-- #proxyDate@maulik10072024 - add option for month and date in proxy date -->
<script type="text/javascript">
    $("#is_fvf_main_proxydate").change(function() {
        // $(".proxy_options").toggle();
        if ($(this).prop('checked')) {
            $(this).parent().parent().find('.proxy_options').show(); //@Maulik@11062024 - show value and alphanumeric radkio buttons
            $(this).parent().parent().find('.proxy_options input[type=radio]:first').prop("checked", true); //@Maulik@11062024 - mark checked default
        } else {
            $(this).parent().parent().find('.proxy_options').hide();
        }
    })

    $("#sku_ids").select2({
        closeOnSelect: false
        //placeholder:"Select Site"
    })
    $('#sku_ids').on("select2:select", function(e) {
        var data = e.params.data.text;
        if (data == 'All') {
            $("#sku_ids > option").prop("selected", "selected");
            $("#sku_ids").trigger("change");
        }
    });
</script>
<!-- end#proxyDate@maulik -->