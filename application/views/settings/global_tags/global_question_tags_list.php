<?php $this->load->view("layout/header"); ?>
<style>
    .dt-buttons {
        right: 0px !important;
    }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Question Tags Add
                    </h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" id="que_tag_form" method="post" action="<?= site_url(); ?>admin/global/question/tag/store">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <?php if (isset($global_tag_id)) { ?>
                    <input type="hidden" name="global_tag_id" value="<?= $global_tag_id; ?>">
                <?php } ?>
                <div class="m-portlet__body">
                    <div class="row">
                        <!-- Tag Name Field -->
                        <div class="col-12 col-md-6">
                            <div class="form-group mb-3">
                                <label for="global_tag_name" class="form-label">
                                    Tag Name <span class="required-star text-danger">*</span>
                                </label>
                                <input placeholder="Enter Tag Name" class="form-control m-input custom-input-height" type="text" value="<?= isset($global_tag_id) ? $edit_data->global_tag_name : ''; ?>" id="global_tag_name" name="global_tag_name" required="">
                            </div>
                        </div>

                        <!-- Tag Type Field -->
                        <div class="col-12 col-md-6">
                            <div class="form-group mb-3">
                                <label for="global_tag_type" class="form-label">
                                    Tag Type <span class="required-star text-danger">*</span>
                                </label>
                                <select name="global_tag_type" id="global_tag_type" class="form-control m-select2 custom-input-height" required="" style="width:100%;">
                                    <option value="">Select Tag Type</option>
                                    <option value="question" <?= isset($global_tag_id) && $edit_data->global_tag_type == 'question' ? 'selected' : ''; ?>>Question</option>
                                    <option value="checksheet" <?= isset($global_tag_id) && $edit_data->global_tag_type == 'checksheet' ? 'selected' : ''; ?>>Checksheet</option>
                                    <option value="section" <?= isset($global_tag_id) && $edit_data->global_tag_type == 'section' ? 'selected' : ''; ?>>Section</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tag Module Field -->
                        <div class="col-12 col-md-6">
                            <div class="form-group mb-3">
                                <label for="module_id" class="form-label">
                                    Tag Module <span class="required-star text-danger">*</span>
                                </label>
                                <select name="module_id[]" id="module_id" class="form-control m-select2 custom-input-height" required="" multiple style="width:100%;">
                                    <option value="">Select Tag Module Type</option>
                                    <?php foreach ($module_list as $key => $mvalue) { ?>
                                        <option value="<?= $mvalue->module_id; ?>" <?= isset($global_tag_id) && in_array($mvalue->module_id, explode(',', $edit_data->module_id)) ? "selected" : ""; ?>><?= $mvalue->module_name; ?></option>
                                    <?php } ?>
                                </select>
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
                                <a href="<?= site_url(); ?>admin/global/question/tag/list" class="btn btn-secondary">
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


    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!-- Remove reset button form here  #Maulik@22-03-2024 -->
            <table id="sample_1" class="table-bordered display hidden">
                <thead>
                    <tr>
                        <th>Tag Name</th>
                        <th>Tag Type</th>
                        <th>Tag Module</th>
                        <th>Tag Module Type</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($gtags_list != '') {
                        foreach ($gtags_list as $key => $value) {
                            if ($value->module_id != null) { //@pravesh@10062024 - Multiple selection
                                $module_ids = rtrim($value->module_id, ',');
                                $module_data = $this->db->query("SELECT group_concat(module_name) as moduleName FROM modules where module_id IN ($module_ids) ")->row_array();
                                //$module_data = $this->db->query("SELECT group_concat(module_name) as moduleName FROM modules where module_id IN ($value->module_id) ")->row_array();  
                            } else {
                                $module_data = [];
                            }

                    ?>
                            <tr>
                                <td><?= !empty($value->global_tag_name) ? $value->global_tag_name : '-'; ?></td>
                                <td><?= $value->global_tag_type; ?></td>
                                <td><?= (!empty($module_data) ? $module_data['moduleName'] : ''); ?></td>
                                <td><?= ucwords(str_replace(['_', '-'], ' ', $value->global_tag_module_type)); ?></td>

                                <td class="text-center">
                                    <div class="dropdown">
                                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">

                                            <a class="dropdown-item" href="<?= site_url(); ?>admin/global/question/tag/list?global_tag_id=<?= $value->global_tag_id; ?>">
                                                <img src="<?= site_url(); ?>assets/image_used/edit.svg" alt="Edit"> Edit
                                            </a>
                                            <a class="dropdown-item" href="<?= site_url(); ?>admin/global/question/tag/list?global_tag_id=<?= $value->global_tag_id; ?>" onclick="return confirm('Are you sure want to delete?')">
                                                <img src="<?= site_url(); ?>assets/image_used/Delete.svg" alt="Delete" class="deleteIcon ml-0"> Delete
                                            </a>


                                        </div>
                                    </div>
                                </td>
                              
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>
    div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table.dataTable.no-footer { border-bottom: none !important;}
</style>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
    }

    .dataTables_filter label {
        width: 100%;
        display: flex !important;
        align-items: center;
    }

    .dataTables_filter input {
        width: 100% !important;
        margin-left: 10px !important;
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
    button.dt-button.buttons-excel{
        margin-left:0 !important;
    }
}
</style>
<!-- @end -->
<script type="text/javascript">
    $('#sample_1').dataTable({
        "bSort": false,
        "ordering": false,
        order: [],
        dom: 'fBrtlip',
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
        "language": {
            "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        "drawCallback": function(settings) {
            $(".company_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#global_tag_module_type').select2({
        placeholder: "Select Tag Module Type"
    });
    $('#module_id').select2({
        placeholder: "Select Tag Module"
    });
    $("#global_tag_type").select2({
        placeholder: "Select Tag Type"
    })
</script>
<!-- @Maulik@18062024 - remove data selected for edit after clicking on delete -->
<script type="text/javascript">
    function confirmDelete() {
        if (confirm('Are you sure want to delete?')) {
            $.ajax({
                type: 'GET',
                success: function(data) {
                    window.location.href = "<?= site_url(); ?>admin/global/question/tag/list";
                },
            });
            return true;
        } else {
            // Cancel deletion
            return false;
        }
    }
</script>