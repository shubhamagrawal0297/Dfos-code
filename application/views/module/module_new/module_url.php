<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
?>
<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    span.removeURL {
        margin-top: 10px;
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
    div#sample_2_wrapper{
		width: 100% !important;
		margin-top: 0 !important;
	}
	.addURL { margin-top: 16px; margin-bottom: 13px;}
</style>

<div class="m-content">
    <?php $this->load->view('company/externla_reports/report_header'); ?>
    <!-- <div class="row">
        <div class="col-md-12"> -->
            <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">External Dashboard</h3>
                        </div>
                    </div>
                </div>
                <!-- <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <div class="tab-buttons">
                                <a href="<?= site_url(); ?>admin/module/url?module_id=<?= $module_id ?>" class="tab-button <?= ($screen_type == 'module_url') ? 'active' : '' ?>" id="dashboard-report">Dashboard Report</a>
                                <a href="<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button?module_id=<?= $module_id ?>" class="tab-button" id="ttm-dynamic-button">Task To Me Dynamic Button</a>
                                <a href="<?= site_url(); ?>admin/module/formviaform/qrlabel-redirection?module_id=<?= $module_id ?>" class="tab-button" id="ttm-dynamic-button">QR Label Redirection</a>
                                
                            </div>
                        </div>
                    </div>
                    <span>
                        <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-dark back-btn">Back</a>
                    </span>
                </div> -->
                <div class="m-portlet__body">
                    <?php $this->load->view("layout/flash_messages"); ?>

                    <div class="row col-md-12">
                        <div class="col-md-3 mt-20 ml-1">
                            <label class="form-label">Module</label>
                            <select class="form-control m-select2" id="module_list" name="module_id" style="width: 100%;">
                                <?php foreach ($module_list as $key => $value) { ?>
                                    <option value="<?=$value->module_id;?>" <?=$module_id == $value->module_id ? "selected" : "";?>><?=$value->module_name;?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/module/url/store" id="module_url_forms" enctype="multipart/form-data">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <div class="m-portlet__body" style="overflow-x: auto;" >
                            <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                            <table class="table table-bordered resourceTbl mb-0" id="sample_2" style="width: 100% !important;">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Dashboard URL</th>
                                        <th>Height</th>
                                        <th>Display in Web</th>
                                        <th>Display in New Web</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (isset($edit_data) && count($edit_data) > 0) {

                                        foreach ($edit_data as $key => $value) { ?>
                                        <tr class="urlSection">
                                            <input type="hidden" value="<?= $key; ?>" name="row_length">
                                            <!-- @maulik@16-07-2024 - add hidden field value of modules_url_id -->
                                            <input type="hidden" name="modules_url_id[]" value="<?= $value->modules_url_id; ?>">
                                            <!-- end@maulik -->
                                            <td>
                                                <div class="form-group mb-0">
                                                    <input class="form-control m-input" type="text" value="<?= $edit_data ? $value->title : ''; ?>" name="title[]" required="" placeholder="Enter Title">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group mb-0">
                                                    <input class="form-control m-input" type="url" value="<?= $edit_data ? $value->url : ''; ?>" name="url[]" placeholder="Enter Dashboard Url" required="">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group mb-0">
                                                    <input class="form-control m-input" type="text" value="<?= $edit_data ? $value->height : ''; ?>" name="height[]" required="" placeholder="Enter Height in numbers">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group mb-0">
                                                    <div class="m-checkbox-list">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="disp_status[<?= $key; ?>]" value="1" <?= !empty($edit_data) && $value->url_status == '1' ? 'checked' : ''; ?>> Display in Web 
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>  
                                            </td>   
                                            <td>
                                                <div class="form-group mb-0">
                                                    <div class="m-checkbox-list">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="disp_new_tab[<?= $key; ?>]" value="1" <?= !empty($edit_data) && $value->disp_new_tab == '1' ? 'checked' : ''; ?>> Display in New Tab 
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td align="center">
                                                <div class="form-group mb-0">
                                                    <!-- <span class="removeURL" data-rel="<?= $value->modules_url_id ?>"><i class="fa fa-trash"></i></span> -->
                                                    <a title="Delete" class="removeURL" data-rel="<?= $value->modules_url_id ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="ml-0"> </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                        }
                                    } else { ?>
                                        <tr class="urlSection">
                                            <input type="hidden" value="0" name="row_length">
                                            <!-- @maulik@16-07-2024 - add hidden field value of modules_url_id -->
                                            <input type="hidden" name="modules_url_id[]" value="">
                                            <!-- end@maulik -->
                                            <td>
                                                <div class="form-group mb-0">
                                                    <input class="form-control m-input" type="text" value="" name="title[]" required="" placeholder="Enter Title">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group mb-0">
                                                    <input class="form-control m-input" id="url_dash" type="url" value="" name="url[]" placeholder="Enter Dashboard Url" required="">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group mb-0">
                                                    <input class="form-control m-input" type="text" value="" name="height[]" required="" placeholder="Enter Height in numbers">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group mb-0">
                                                    <div class="m-checkbox-list">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="disp_status[]" value="1" > Display in Web 
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>                                            
                                            <td>
                                                <div class="form-group mb-0">
                                                    <div class="m-checkbox-list">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="disp_new_tab[]" value="1">&nbsp;Display in New Tab 
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td align="center">
                                                <div class="form-group mb-0">
                                                    <span class="removeURL"><i class="fa fa-trash"></i></span>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php
                                    } ?>
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-12">
                                    <button type="button" class="cloneTableRow btn btn-add addURL"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                </div>
                            </div>
                            <!-- <div class="btn btn-primary addURL ml-5 mt-5">
                                Add new
                            </div> -->
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" class="btn btn-success"> Submit </button>
                                        <!-- <button type="button" onclick="window.location.href='<?= site_url(); ?>admin/module/new/list'" class="btn btn-secondary">Cancel</button> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <!-- </div>
    </div> -->
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#module_list').select2({
        placeholder:"Select Module"
    });
    // Change event handler
    $(document).on('change', '#module_list', function() {
        var moduleId = $(this).val();
        window.location.href = site_url+"admin/module/url?module_id="+moduleId;
    });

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
        var $row = $(this).parents('.urlSection');
        if (typeof id != 'undefined') {
            showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
                if (!(result.isConfirmed || result.value)) {
                    return;
                }
                $row.remove();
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
            });
            return;
        }
        if ($('.urlSection').length > 1) {
            $row.remove();
        }
    });
</script>