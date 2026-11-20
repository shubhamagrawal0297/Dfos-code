<!-- By Maulik 22April2024 Created for module details -->
<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
<style>
    .renew-subs {
        padding: 10px;
        background-color: rgb(17, 28, 49);
    }

    .dt-buttons {
        right: 0px !important;
    }

    .order-history-div {
        color: black;
        background-color: #f2f3f8;
        padding-left: 8px;
        padding-top: 9px;
        padding-bottom: 3px;
        margin-bottom: 5px;
    }

    .styled-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 16px;
        resize: vertical;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .styled-textarea:focus {
        border-color: #4A90E2;
        box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
        outline: none;
    }

    .action-switch {
        float: right;
        margin-top: -50px;
    }

    #sample_1>tbody>tr>td {
        word-break: break-all;
    }
</style>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">

<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <!-- <a href="<?= site_url() ?>admin/module/edit/<?= $module_id ?>" class="btn btn-secondary mb-2">Back</a> -->
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Module Info - <?= $module_details->module_name ?? '' ?>
                    </h3>
                </div>
                <div class="action-switch">
                    <!-- <a href="<?= site_url('admin/module/list/new'); ?>" class="btn btn-secondary">Back</a> -->
                </div>
            </div>
        </div>
        <!-- @nilesh@13062025 ## module details changes  -->
        <div class="m-portlet__body">
            <form id="module_details_form" action="<?= site_url('admin/module/info/data/store'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?= $module_id ?>">
                <input type="hidden" name="id" value="<?= ($edit_data->id ?? 0) ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="info_title">Title</label>
                            <input class="form-control form-control-inline" type="text" id="info_title" name="info_title" value="<?= ($edit_data->info_title ?? '') ?>" placeholder="Enter Title" autocomplete="off" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Attachment File</label>
                            <input type="file" name="attachment_file" class="form-control form-control-inline" value="" />
                            <?php
                            if ($edit_data && $edit_data->info_attachment):
                                $filePath = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $edit_data->info_attachment_file_path;
                                echo "<a href='{$filePath}' target='_blank' rel='noopener noreferrer'>View file</a>";
                            endif;
                            ?>
                        </div>
                        <div class="col-md-12 form-group">
                            <label for="info_description">Description</label>
                            <textarea class="form-control form-control-inline styled-textarea" id="info_description" name="info_description" rows="5" cols="10" placeholder="Enter Description" required><?= ($edit_data->info_description ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <a href="<?= site_url(); ?>admin/module/info/<?= $module_id; ?>" class="btn default btn-secondary">Cancel</a>
                                <button type="submit" class="btn default btn-success ">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- //@Nilesh@13062025#moduledetailnewrow -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body table-responsive">
            <table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Module Name</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Attachment File</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list as $row): ?>
                        <tr>
                            <td><?= $module_details->module_name ?? '' ?></td>
                            <td><?= $row->info_title; ?></td>
                            <td><?= $row->info_description; ?></td>
                            <td><?= $row->info_attachment ? '<a href="' . site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $row->info_attachment_file_path . '" target="_blank" rel="noopener noreferrer">View File</a>' : '' ?></td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                        <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a title="Edit" class="dropdown-item" href="<?= site_url(); ?>admin/module/info/<?= $module_id ?>?id=<?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                        <a title="Delete" class="dropdown-item" onclick="return confirm('Are you sure want to delete?')" href="<?= site_url(); ?>admin/module/info/data/delete/<?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                        <?php if($isAddIconAvailable) :?>
                                        <a title="Add Plant" class="dropdown-item plantAddPopup" data-site-id="<?=$row->site_id;?>" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Add Plant"> Add Plant </a>
                                        <?php endif;?>
                                        
                                    </div>
                                </div>
                                <!-- <a href="<?= site_url(); ?>admin/module/info/<?= $module_id ?>?id=<?= $row->id; ?>">
                                    <i class="flaticon-edit-1 editIcon"></i>
                                </a>
                                <a href="<?= site_url(); ?>admin/module/info/data/delete/<?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a> -->
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- end -->
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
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

    /* Clean up button margins */
    button.dt-button.buttons-excel {
        margin-left: 0;
        /* margin-bottom: 0.5rem !important; */
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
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
        buttons: [{
            extend: 'excelHtml5',
            text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
            titleAttr: 'Excel',
            exportOptions: {
                columns: ':not(:last-child)' // Exclude last column (usually actions)
            }
        }],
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
            aTargets: [-1] // Make the last column unsortable
        }]
    });
</script>