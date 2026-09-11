<?php
$this->load->view("layout/header");
$edit_data = isset($edit_data) ? $edit_data : null;
$acknowledgement_id = isset($acknowledgement_id) ? $acknowledgement_id : '';
$is_edit = !empty($edit_data);
$form_title = $is_edit ? (string) $edit_data->acknowlegment_title : '';
$form_description = $is_edit ? (string) $edit_data->acknowlegment_description : '';
$form_checkbox_title = $is_edit ? (string) $edit_data->acknowlegment_checkbox_title : '';
$form_button_title = $is_edit ? (string) $edit_data->acknowlegment_button_title : '';
$list_data = !empty($user_acknowledgement_list) ? $user_acknowledgement_list : array();
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    .acknowledgement-table-portlet,
    #sample_1 {
        font-family: 'Outfit', sans-serif !important;
    }
    .acknowledgement-table-portlet {
        background-color: #FFFFFF !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        padding: 24px !important;
    }
    #sample_1_wrapper #sample_1 {
        border-collapse: collapse !important;
        border: none !important;
    }
    #sample_1_wrapper thead th,
    #sample_1_wrapper .dataTables_scrollHead thead th,
    #sample_1_wrapper .dataTables_scrollHead table thead th,
    .dataTables_scrollHead table thead th,
    #sample_1 thead th {
        background-color: #F8FAFC !important;
        color: #2C2D33 !important;
        font-size: 14px !important;
        font-weight: 400 !important;
        letter-spacing: normal !important;
        text-transform: uppercase !important;
        border-bottom: 1px solid #E1E2E9 !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        padding: 10px 12px !important;
        vertical-align: middle !important;
    }
    #sample_1_wrapper tbody td {
        padding: 10px 12px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #E1E2E9 !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        font-size: 14px !important;
        color: #6E7079 !important;
        font-family: Poppins !important;
        font-weight: 400;
        background-color: #FFFFFF !important;
    }
    #sample_1_wrapper tbody tr:hover td {
        background-color: #F8FAFC !important;
    }
    #sample_1_filter {
        float: left !important;
        margin-bottom: 15px !important;
    }
    #sample_1_filter label {
        position: relative !important;
        display: inline-flex !important;
        align-items: center !important;
        margin-bottom: 0 !important;
    }
    #sample_1_filter img {
        position: absolute !important;
        left: 14px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        width: 14px !important;
        height: 14px !important;
        pointer-events: none !important;
    }
    #sample_1_filter input {
        border: 1px solid #DBE3EE !important;
        border-radius: 10px !important;
        padding: 8px 16px 8px 38px !important;
        font-size: 14px !important;
        color: #1F2937 !important;
        background-color: #FFFFFF !important;
        height: 40px !important;
        outline: none !important;
        width: 260px !important;
    }
    table.dataTable.display tbody td{
        border-top: 1px solid #ddd !important;
        border-bottom: 1px solid #ddd !important;
    }
    #sample_1_wrapper .dt-buttons {
        float: right !important;
        margin-bottom: 15px !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    #sample_1_wrapper button.dt-button.buttons-excel,
    #sample_1_wrapper button.dt-button.buttons-pdf {
        background-color: #EAF8F0 !important;
        border: 1px solid #519C66 !important;
        color: #519C66 !important;
        border-radius: 10px !important;
        padding: 8px 20px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        height: 40px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        box-shadow: none !important;
        margin-left: 10px !important;
        text-transform: none !important;
    }
    .sf-dt-footer {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 12px 20px !important;
        width: 100% !important;
        margin: 20px 0 0 0 !important;
        padding: 14px 18px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }
    .sf-dt-footer__meta {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 10px 18px !important;
    }
    .sf-dt-footer .dataTables_length,
    .sf-dt-footer .dataTables_info {
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .sf-dt-footer .dataTables_length select {
        width: auto !important;
        min-width: 68px !important;
        height: 36px !important;
        padding: 0 30px 0 12px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        background-color: #fff !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #334155 !important;
    }
    .sf-dt-footer .dataTables_info {
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #64748b !important;
    }
    .sf-dt-footer .dataTables_paginate {
        display: inline-flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        margin-left: auto !important;
        float: none !important;
        padding: 0 !important;
    }
    .sf-dt-footer .dataTables_paginate .paginate_button {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 36px !important;
        height: 36px !important;
        margin: 0 3px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        background: #fff !important;
        color: #475569 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        padding: 0 12px !important;
    }
    .sf-dt-footer .dataTables_paginate .paginate_button.current,
    .sf-dt-footer .dataTables_paginate .paginate_button.current:hover {
        background: #1f73bc !important;
        border-color: #1f73bc !important;
        color: #fff !important;
    }
    .dataTables_scroll {
        overflow: hidden !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        margin-top: 15px !important;
        background-color: #FFFFFF !important;
    }
    div.dt-buttons{
        right: 0 !important;
    }
    button.dt-button{
        margin-right : 0 !important;
    }
    .dataTables_wrapper{
        margin-top:0 !important;
    }
    .company-header-container {
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        padding: 20px 24px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        font-family: 'Outfit', sans-serif !important;
    }
    .add-acknowledgement-card {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important;
        padding: 32px !important;
        margin-bottom: 30px !important;
        font-family: 'Outfit', sans-serif !important;
    }
    .add-acknowledgement-card .m-portlet__head {
        border-bottom: none !important;
        height: auto !important;
        padding: 0 0 20px 0 !important;
    }
    .add-acknowledgement-card .m-portlet__body {
        padding: 0 !important;
    }
    .add-acknowledgement-card label {
        font-family: 'Outfit', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        margin-bottom: 8px !important;
    }
    .add-acknowledgement-card .form-control {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        padding: 8px 14px !important;
        font-size: 14px !important;
        color: #334155 !important;
        box-shadow: none !important;
        font-family: 'Outfit', sans-serif !important;
    }
    .add-acknowledgement-card textarea.form-control {
        height: auto !important;
        min-height: 90px !important;
    }
    .add-acknowledgement-card .form-control:focus {
        border-color: #3B82F6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
        outline: none !important;
    }
    .add-acknowledgement-card .btn-success {
        background-color: #5670F1 !important;
        border: none !important;
        border-radius: 8px !important;
        color: #FFFFFF !important;
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 14px !important;
    }
    .add-acknowledgement-card .btn-secondary {
        background-color: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 8px !important;
        color: #6C7D91 !important;
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        text-decoration: none !important;
        display: inline-block !important;
    }
    .add-acknowledgement-card .btn-secondary:hover {
        background-color: #F8FAFC !important;
        color: #475569 !important;
        border-color: #CBD5E1 !important;
    }
    #sample_1_wrapper .m-switch,
    #sample_1_wrapper .m-switch > label {
        position: relative;
        display: inline-block;
        vertical-align: middle;
    }
    #sample_1_wrapper .m-switch input:empty {
        margin-left: 0 !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        height: 100% !important;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container" style="margin-bottom: 24px !important;">
                <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; flex-direction: column;">
                        <h1 class="main-page-title" style="margin: 0 0 2px 0 !important; font-size: 20px !important; font-weight: 600 !important; font-family: 'Outfit', sans-serif !important; color: #0F172A !important;">
                            <?= $is_edit ? 'Edit User Acknowledgement' : 'User Acknowledgement Add'; ?>
                        </h1>
                        <p class="main-page-desc" style="margin: 0 !important; font-size: 13px !important; color: #64748B !important; font-family: 'Outfit', sans-serif !important;">Manage user acknowledgement content, checkbox text and button title.</p>
                    </div>
                </div>
            </div>

            <div class="m-portlet m-portlet--tab add-acknowledgement-card">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-login__form m-form" action="<?= site_url(); ?>admin/user/acknowledgement/add" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php if ($is_edit) { ?>
                    <input type="hidden" name="acknowledgement_id" value="<?= (int) $acknowledgement_id; ?>">
                    <?php } ?>
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Acknowledgement Title <span class="required-star">*</span></label>
                                    <input class="form-control m-input" type="text" placeholder="Acknowledgement title" name="acknowlegment_title" value="<?= htmlspecialchars($form_title, ENT_QUOTES, 'UTF-8'); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Checkbox Title</label>
                                    <input class="form-control m-input" type="text" placeholder="Checkbox title" name="acknowlegment_checkbox_title" value="<?= htmlspecialchars($form_checkbox_title, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Acknowledgement Description</label>
                                    <textarea class="form-control m-input" name="acknowlegment_description" rows="4" placeholder="Acknowledgement description"><?= htmlspecialchars($form_description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Button Title</label>
                                    <input class="form-control m-input" type="text" placeholder="Button title" name="acknowlegment_button_title" maxlength="255" value="<?= htmlspecialchars($form_button_title, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot pl-0 pr-0 pb-0" style="border-top: 1px solid #E2E8F0 !important; padding: 20px 0 0 0 !important; margin-top: 24px !important; background: transparent !important;">
                            <div class="row">
                                <div class="col-12 text-right">
                                    <button type="Submit" class="btn btn-success"><?= $is_edit ? 'Update' : 'Submit'; ?></button>
                                    <a href="<?= site_url(); ?>admin/user/acknowledgement/list" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white acknowledgement-table-portlet" id="acknowledgement-table-container" style="display: none;">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Checkbox Title</th>
                        <th>Button Title</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list_data as $value) {
                        $row_id = (int) $value->id;
                        $row_title = (string) $value->acknowlegment_title;
                        $row_description = (string) $value->acknowlegment_description;
                        $row_checkbox = (string) $value->acknowlegment_checkbox_title;
                        $row_button = (string) $value->acknowlegment_button_title;
                        $is_active = ((int) $value->acknowlegment_status === 1);
                        $desc_display = (strlen($row_description) > 80) ? substr($row_description, 0, 80) . '...' : $row_description;
                    ?>
                    <tr>
                        <td><?= $row_id; ?></td>
                        <td><?= htmlspecialchars($row_title, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($desc_display, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($row_checkbox, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($row_button, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="text-center">
                            <span class="m-switch m-switch--outline m-switch--warning">
                                <label class="mb-0">
                                    <input type="checkbox" class="acknowledgement_status_change" name="acknowlegment_status" rel="<?= $row_id; ?>" <?= $is_active ? 'checked="checked"' : ''; ?>>
                                    <span></span>
                                </label>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="dropdown">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" alt="Actions" style="margin-top: 4px">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="<?= site_url(); ?>admin/user/acknowledgement/list?acknowledgement_id=<?= $row_id; ?>">
                                        <img src="<?= site_url(); ?>assets/image_used/Metrix.svg" alt="Edit"> Edit
                                    </a>
                                    <a class="dropdown-item" href="<?= site_url(); ?>admin/user/acknowledgement/delete?acknowledgement_id=<?= $row_id; ?>" onclick="return confirm('Are you sure you want to delete this acknowledgement')">
                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg" alt="Delete"> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $(document).ready(function(){
        $('#sample_1').DataTable({
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4]
                    }
                }
            ],
            "language": {
                "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 10,
            "drawCallback": function() {
                var $wrapper = $('#sample_1_wrapper');
                var $footer = $wrapper.children('.sf-dt-footer').first();
                if (!$footer.length) {
                    $footer = $('<div class="sf-dt-footer" aria-label="Table pagination"></div>');
                    $wrapper.append($footer);
                }
                var $meta = $footer.children('.sf-dt-footer__meta').first();
                if (!$meta.length) {
                    $meta = $('<div class="sf-dt-footer__meta"></div>');
                    $footer.prepend($meta);
                }
                $wrapper.children('.dataTables_length').appendTo($meta);
                $wrapper.children('.dataTables_info').appendTo($meta);
                $wrapper.children('.dataTables_paginate').appendTo($footer);
            },
            "lengthMenu": [ 10, 50, 100, 200, 500, 1000 ],
            "bSort": false,
            "initComplete": function() {
                $('#acknowledgement-table-container').fadeIn(200);
                setTimeout(function(){
                    var table = $('#sample_1').DataTable();
                    table.columns.adjust();
                }, 100);
            }
        });

        $('#sample_1').on('change', '.acknowledgement_status_change', function(event) {
            var $this = $(event.target);
            var state = event.target.checked;
            var acknowledgementId = $this.attr('rel');
            var status = state === true ? 1 : 0;

            $.ajax({
                type: 'POST',
                url: site_url + 'admin/user/acknowledgement/change-status',
                dataType: 'json',
                data: {
                    acknowledgement_id: acknowledgementId,
                    acknowlegment_status: status
                },
                success: function(response) {
                    if (!response || response.status !== true) {
                        $this.prop('checked', !state);
                    }
                },
                error: function() {
                    $this.prop('checked', !state);
                }
            });
        });
    });
</script>
