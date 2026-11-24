<?php
// @maulik@11092024##botapinewmenu
$nameLabel = "BOT";
?>
<?php $this->load->view("layout/header"); ?>

<style>
    .dt-buttons {
        right: 0px !important;
    }
    #sample_1 th:nth-child(1) {
        min-width: 50px;
    }
    #sample_1 th:nth-child(2) {
        min-width: 200px;
    }

    #sample_1 th:nth-child(4) {
        min-width: 100px;
    }

    #sample_1 th:nth-child(5) {
        min-width: 100px;
    }

    .buttons-excel {
        margin-left: 10px;
    }

    th {
        text-transform: uppercase;
    }

    .control_icons {
        cursor: pointer;
    }

    #sample_1 thead tr th {
        background-color: #ffffff;
        color: #575962;
    }

    #sample_1_wrapper {
        width: 100%;
        overflow-x: auto;

    }



    /* #sample_1.dataTable tbody td {
        word-wrap: break-word;
    } */
    /* @maulik@25102024 ## password masking */
    .input-group-addon a,
    a:hover {
        color: #565252;
    }

    .input-group .input-group-addon {
        background-color: #d5d6d9;
    }
    table.dataTable.no-footer { border-bottom: none !important;}

    /* end */
</style>
<div class="m-content">


    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width: 100%;">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        BOT API
                    </h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/bot-api/store" id="module_url_forms" enctype="multipart/form-data" autocomplete="off">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="m-portlet__body">
                    <input type="hidden" name="modules_url_id" value="<?= $modules_url_id; ?>">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="title" class="form-label">Modules</label>
                                <select class="form-control m-input" id="module_id" name="module_id" required>
                                    <option value="0">No Module</option>
                                    <?php foreach ($modules_list as $keyM => $value): ?>
                                        <option value="<?= $value->module_id; ?>" <?= $value->module_id === $edit_data->module_id ? 'selected' : '' ?>>
                                            <?= $value->module_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="title" class="form-label">
                                    <?= $nameLabel; ?> Location
                                </label>
                                <select class="form-control m-input" value="" id="tasktome_location" name="tasktome_location[]" required="">
                                    <option></option>
                                    <?php foreach ($btnAddLocationArray as $keyL => $btnLocation): ?>
                                        <option <?= is_array($edit_data->is_button_location_ar) && in_array($keyL, $edit_data->is_button_location_ar) ? 'selected' : '' ?> value="<?= $keyL; ?>"><?= $btnLocation; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="url" class="form-label">
                                    <?= $nameLabel; ?> Title
                                </label>
                                <input class="form-control m-input" id="button_title" value="<?= !empty($edit_data) ? $edit_data->title : '' ?>" type="text" name="button_title" placeholder="Enter Button Title" required="" autocomplete="off">
                            </div>
                        </div>
                        <!-- End -->
                    </div>
                    <div class="row ">
                        <div class="col-md-8">
                            <div class="form-group ">
                                <label for="url" class="form-label">
                                    <?= $nameLabel; ?> URL
                                </label>
                                <input class="form-control m-input" id="report_url" type="url" value="<?= !empty($edit_data) ? $edit_data->url : '' ?>" name="report_url" placeholder="Enter Report Url" required="">
                                <!-- <textarea rows="3" class="form-control m-input" id="report_url" type="url" value="" name="report_url" placeholder="Enter Report Url" required=""><?= !empty($edit_data) ? $edit_data->url : '' ?></textarea> -->
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" form-group ">
                                <label>BOT Conf</label>
                                <input type="text" name="bot_conf" id="botconf" value='<?= $edit_data && $edit_data->botData ? $edit_data->botData->bot_conf : ''; ?>' placeholder="Bot Conf" class="form-control" />
                            </div>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>BOT Note</label>
                                <input type="text" name="bot_note" id="botnote" value="<?= $edit_data && $edit_data->botData ? $edit_data->botData->bot_note : ''; ?>" placeholder="Bot Note" class="form-control" autocomplete="off" />
                            </div>
                        </div>
                        <!-- @maulik@31012025 ## bot_credentials ## remove bot username and password field -->
                        <!-- <div class="col-md-4">
                                <div class="col-md-12 form-group m-form__group">
                                    <label>BOT API Username</label>
                                    <input type="text" name="bot_user" id="botuser" value="<?= $edit_data && $edit_data->botData ? $edit_data->botData->bot_user : ''; ?>" placeholder="Bot User" class="form-control" autocomplete="off"/>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="col-md-12 form-group m-form__group">
                                    <label>BOT API Password</label>
                                    @maulik@25102024 ## password masking
                                    <div class="input-group toggle-password" id="show_hide_password">
                                        <input type="password" name="bot_pass" id="botpass" value="<?= $edit_data && $edit_data->botData ? $edit_data->botData->bot_pass : ''; ?>" placeholder="Bot Pass" class="form-control" autocomplete="new-password"/>
                                        <div class="input-group-addon">
                                            <a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    end
                                </div>
                            </div> -->
                    </div>

                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?= site_url(); ?>admin/bot-api/add" class="btn btn-secondary">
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
                        <th>Type</th>
                        <th>Module</th>
                        <th>Button Title</th>
                        <th>Report URL</th>
                        <th>Task to me location</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($boat_api_data as $data) :
                        $isEmptyBotRow = empty($data->module_id) && empty($data->title) && empty($data->url) && empty($data->is_button_location);
                        if ($isEmptyBotRow) {
                            continue;
                        }
                        $locationMapping = $btnAddLocationArray;

                        $locations = $data->is_button_location && is_string($data->is_button_location) ? explode(',', $data->is_button_location) : [];

                        $locationNames = array_map(function ($loc) use ($locationMapping) {
                            return $locationMapping[$loc] ?? $locationMapping[$loc];
                        }, $locations);
                        $data->is_button_location_names = implode(', ', $locationNames);
                        $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $data->module_id), "module_id,module_name")[0] ?? '';
                        $moduleName = is_object($module_data) ? ($module_data->module_name ?? '') : '';
                    ?>
                        <tr>
                            <td>BOT API</td>
                            <td><?= $moduleName ?></td>
                            <td><?= $data->title ?? '' ?></td>
                            <td style="word-wrap: break-word;"><?= $data->url ?? '' ?></td>
                            <td><?= $data->is_button_location_names ?? '' ?></td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                        <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">

                                        <a class="dropdown-item" href="<?= site_url(); ?>admin/bot-api/add?modules_url_id=<?= $data->modules_url_id ?>">
                                            <img src="<?= site_url(); ?>assets/image_used/edit.svg" alt="Edit"> Edit
                                        </a>
                                        <a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="<?= site_url(); ?>admin/bot-api/delete/<?= $data->modules_url_id ?>">
                                            <img src="<?= site_url(); ?>assets/image_used/Delete.svg" alt="Delete" class="deleteIcon ml-0"> Delete
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>


</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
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
    $('#checksheet_id').select2({
        placeholder: 'Select Checksheet', // Optional placeholder text
        width: '100%' // Set the width of the dropdown
    });

    $('#tasktome_location').select2({
        placeholder: 'Select Location',
        width: '100%'
    });

    // @maulik@11092024 ## add module selection
    $('#module_id').select2({
        // placeholder: 'Select Module',
        width: '100%'
    });
    // end@maulik#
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
<script>
    function confirmDelete(link) {
        if (confirm("Are you sure you want to delete?")) {
            return true; // Proceed with the deletion
        } else {
            return false; // Cancel the deletion
        }
    }
</script>

<!-- @maulik@12092024 ##botapinewmenu -->
<script type="text/javascript">
    $(document).ready(function() {
        var $tasktomeLocation = $('#tasktome_location');
        var allOptions = $tasktomeLocation.find('option').clone(); // Clone all options to restore later if needed

        // Function to update the second dropdown based on the selected module
        function updateTasktomeLocation(selectedModuleId) {
            // Clear the dropdown first
            $tasktomeLocation.empty();

            if (selectedModuleId === '0') {
                // If "No Module" is selected (value = 0), add the option with value "0" only
                //@kiran@20032025#findnextformidbot - value:18
                var optionDisplay = allOptions.filter('[value="12"], [value="14"], [value="15"], [value="18"]');
                $tasktomeLocation.append(optionDisplay);
            } else {
                // Add all options except the one with value "0"
                //@kiran@20032025#findnextformidbot  - value:18
                var optionsToShow = allOptions.not('[value="12"], [value="14"], [value="15"], [value="18"]');
                $tasktomeLocation.append(optionsToShow);
            }

            // Reset the dropdown selection
            // $tasktomeLocation.val(''); // Clear the selected value
        }

        // Check initial value of module_id and update tasktome_location
        updateTasktomeLocation($('#module_id').val());

        // Update tasktome_location when module_id changes
        $('#module_id').change(function() {
            var selectedModuleId = $(this).val();
            updateTasktomeLocation(selectedModuleId);
        });
    });
</script>

<!-- @maulik@25102024 ## password masking -->
<script type="text/javascript">
    $(document).ready(function() {
        // Initialize toggle functionality for all elements with the 'toggle-password' class
        $(".toggle-password a").on('click', function(event) {
            event.preventDefault();
            var input = $(this).closest('.toggle-password').find('input');
            var icon = $(this).find('i');

            if (input.attr("type") == "password") {
                input.attr('type', 'text');
                icon.removeClass("fa-eye-slash").addClass("fa-eye");
            } else {
                input.attr('type', 'password');
                icon.removeClass("fa-eye").addClass("fa-eye-slash");
            }
        });
    });
</script>
<!-- end -->