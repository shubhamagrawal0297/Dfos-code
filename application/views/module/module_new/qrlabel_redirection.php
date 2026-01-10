<!-- //@kiran@25062025#qrlabelredirection - 386950 - Client requires a QR code printed on each route card to show the current state. - (Audit QR) -->
<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    span.removeURL {
        margin-top: 30px;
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
        margin-right: 15px;
        font-size: 14px;
        position: relative;
        top: 20px;
        border-radius: 8px;
    }
    .tab-button.active {
        background-color: #0056b3;
        border: 2px solid #0056b3;
        color: white !important;
    }
    .tab-button:hover {
        text-decoration: none;
    }
    #sample_1 .thead-light th {
        color: #ffffff;
        background-color: #111c31;
        border-color: #f4f5f8;
    }
    .noteSection {
        font-size: 14px;
        float: right;
        display: inline-block;
        position: absolute;
        right: 35px;
        margin-top: 22px;
    }
    .scale {
        scale: 1.2;
    }
    div#qrlabel-rows-table_wrapper{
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
                <!-- <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <div>
                                <a href="<?= site_url(); ?>admin/module/url?module_id=<?= $module_id ?>" class="tab-button" id="dashboard-report">Dashboard Report</a>
                                <a href="<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button?module_id=<?= $module_id ?>" class="tab-button " id="ttm-dynamic-button">Task To Me Dynamic Button</a>
                                <a href="<?= site_url(); ?>admin/module/formviaform/qrlabel-redirection?module_id=<?= $module_id ?>" class="tab-button active" id="ttm-dynamic-button">QR Label Redirection</a>
                            </div>
                        </div>
                    </div>
                    <span>
                        <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>"
                            class="btn btn-dark back-btn">Back</a>
                    </span>
                </div> -->
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text"> Qr Label Redirection </h3>
                            <div class="noteSection">
                                <P><strong>Note:- </strong>Dynamic Variable Names : {audit_id}, {form_id}</P>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="m-portlet__body">
                    <div class="row col-md-12 pr-0">
                        <div class="col-md-3 pl-4">
                            <label class="form-label">Module</label>
                            <select class="form-control m-select2" id="module_list" name="module_id" style="width: 100%;">
                                <?php foreach ($module_list as $key => $value) { ?>
                                    <option value="<?=$value->module_id;?>" <?=$module_id == $value->module_id ? "selected" : "";?>><?=$value->module_name;?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-9 text-right pr-0 pt-20">
                            <a href="<?= site_url('admin/module/formviaform/qrlabel/file-upload'); ?>" class="btn btn-success" style="margin-top: 30px;">File Upload</a>
                        </div>
                    </div>
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/module/formviaform/qrlabel-redirection/store" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <div class="m-portlet__body">
                            <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                            <!-- <div class="row col-md-12 noteSection">
                                <P><strong>Note:- </strong>Dynamic Variable Names : {audit_id}, {form_id}</P>
                            </div> -->
                            
                            <table class="table table-bordered resourceTbl" id="qrlabel-rows-table">
                                <thead>
                                    <tr>
                                        <th style="width: 180px;">Select QR-value</th>
                                        <th style="width: 220px;">Select Checksheet</th>
                                        <th>Redirect URL</th>
                                        <th>Status</th>
                                        <th style="width: 80px;">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // If you have existing rows from the backend, loop and render them here.
                                    // Otherwise, show one empty row by default.
                                    $rows = isset($qrlabel_rows) && is_array($qrlabel_rows) && count($qrlabel_rows) > 0 ? $qrlabel_rows : [(object)['form_id'=>'','report_url'=>'']];
                                    
                                    foreach ($rows as $rowIdx => $row):
                                    ?>

                                    <input type="hidden" name="rows[<?= $rowIdx ?>][modules_url_id]" value="<?= $row ? $row->modules_url_id : ''; ?>">
                                    
                                    <tr>
                                        <td>
                                            <select name="rows[<?= $rowIdx ?>][type]" class="form-control" readonly>
                                                <option value="audit_qrcode" selected>Audit QRcode</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="rows[<?= $rowIdx ?>][form_id]" class="form-control form-select" required>
                                                <option value="">Select Form</option>
                                                <?php foreach ($forms as $form): ?>
                                                    <option value="<?= $form->fvf_main_form_id ?>" <?= ($row->checksheet_id == $form->fvf_main_form_id) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($form->fvf_main_form_name) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="url" name="rows[<?= $rowIdx ?>][report_url]" class="form-control" placeholder="Enter report URL" required value="<?= htmlspecialchars($row->url) ?>" pattern="https?://.+" title="Please enter a valid URL starting with http:// or https://">
                                        </td>
                                        <td>
                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                <label>
                                                    <input type="checkbox" value="1" name="rows[<?= $rowIdx ?>][url_status]" <?= ((isset($row->modules_url_id) && $row->url_status == 1) || empty($row->modules_url_id)) ? "checked" : ""; ?>>
                                                    <span></span>
                                                </label>
                                            </span>
                                            <!-- <input type="checkbox" name="rows[<?= $rowIdx ?>][url_status]" class="form-control checkbox" value="1"
                                                <?php
                                                    // Show checked if:
                                                    // - There is a modules_url_id and url_status is 1 (active)
                                                    // - OR there is no modules_url_id (new/empty row)
                                                    if ((isset($row->modules_url_id) && $row->url_status == 1) || empty($row->modules_url_id)) {
                                                        echo 'checked';
                                                    }
                                                ?>
                                                style="width: auto;margin-right: 7px;"> -->
                                            <!-- <span>
                                                <?= (isset($row->modules_url_id) && $row->url_status == 1) || empty($row->modules_url_id) ? 'Active' : 'Disabled'; ?>
                                            </span> -->
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($row->modules_url_id)): ?>
                                                <a title="Delete" href="<?= site_url('admin/module/formviaform/qrlabel-redirection/delete') ?>?delete_row=<?= $row->modules_url_id ?>&module_id=<?= $module_id ?>" onclick="return confirm('Are you sure you want to delete this row?');" ><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="ml-0"> </a>
                                                <!-- <a href="<?= site_url('admin/module/formviaform/qrlabel-redirection/delete') ?>?delete_row=<?= $row->modules_url_id ?>&module_id=<?= $module_id ?>" 
                                                class="btn btn-danger btn-sm" 
                                                title="Delete Row" 
                                                style="background: #fc0c1359;"
                                                onclick="return confirm('Are you sure you want to delete this row?');">
                                                    &#10060;
                                                </a> -->
                                            <?php else: ?>
                                                <a title="Delete" class="remove-row" href="javascript:void(0);" ><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="ml-0"> </a>
                                                <!-- <a href="javascript:void(0);" 
                                                class="btn btn-danger btn-sm remove-row" 
                                                title="Delete Row" 
                                                style="background: #fc0c1359;">
                                                    &#10060;
                                                </a> -->
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-12">
                                    <button type="button" id="add-new-row" class="cloneTableRow btn btn-add addURL"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" class="btn btn-success"> Submit </button>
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script>
    $(".form-select").select2();
</script>
<script>
    $('#qrlabel-rows-table').dataTable({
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
        window.location.href = site_url+"admin/module/formviaform/qrlabel-redirection?module_id="+moduleId;
    });

    // Forms data from PHP for JS use
    var formsList = <?php echo json_encode($forms); ?>;

    function getRowHtml(idx, formId = '', reportUrl = '') {
        var formOptions = '<option value="">Select Form</option>';
        formsList.forEach(function(form) {
            var selected = (formId == form.fvf_main_form_id) ? 'selected' : '';
            var formName = form.fvf_main_form_name ? form.fvf_main_form_name.replace(/</g, "&lt;") : '';
            formOptions += '<option value="' + form.fvf_main_form_id + '" ' + selected + '>' + formName + '</option>';
        });
        return `<tr>
            <td>
                <select name="rows[${idx}][type]" class="form-control" readonly>
                    <option value="audit_qrcode" selected>Audit QRcode</option>
                </select>
            </td>
            <td>
                <select name="rows[${idx}][form_id]" class="form-control form-select">
                    ${formOptions}
                </select>
            </td>
            <td>
                <input type="url" name="rows[${idx}][report_url]" class="form-control" placeholder="Enter report URL" value="${reportUrl ? reportUrl.replace(/"/g, '&quot;') : ''}" pattern="https?://.+" title="Please enter a valid URL starting with http:// or https://">
            </td>
            <td>
                <span class="m-switch m-switch--outline m-switch--warning">
                    <label>
                        <input type="checkbox" value="1" name="rows[${idx}][url_status]" checked>
                        <span></span>
                    </label>
                </span>
            </td>
            <td class="text-center">
                <a title="Delete" class="remove-row" href="javascript:void(0);" ><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="ml-0"> </a>
            </td>
        </tr>`;
    }
    
    $(document).ready(function() {
        var rowIdx = $('#qrlabel-rows-table tbody tr').length;

        $('#add-new-row').on('click', function() {
            $('#qrlabel-rows-table tbody').append(getRowHtml(rowIdx));
            rowIdx++;
            // Re-initialize select2 for new .form-select elements
            $('#qrlabel-rows-table tbody .form-select').select2({
                width: 'resolve'
            });
        });

        $('#qrlabel-rows-table').on('click', '.remove-row', function() {
            if ($('#qrlabel-rows-table tbody tr').length > 1) {
                $(this).closest('tr').remove();
            }
        });

        // Client-side URL validation before form submit
        $('form').on('submit', function(e) {
            var valid = true;
            $('#qrlabel-rows-table input[type="url"]').each(function() {
                var url = $(this).val().trim();
                // Simple regex for http(s) URLs
                var urlPattern = /^(https?:\/\/)[^\s/$.?#].[^\s]*$/i;
                if (url.length === 0 || !urlPattern.test(url)) {
                    $(this).addClass('is-invalid');
                    valid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            if (!valid) {
                alert('Please enter valid URLs starting with http:// or https://');
                e.preventDefault();
            }
        });
    });
</script>