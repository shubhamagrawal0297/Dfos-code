<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .buttons-excel {
        margin-left: 10px;
    }

    th {
        text-transform: uppercase;
    }

    .control_icons {
        cursor: pointer;
    }

    
    /* CSS to make the header sticky and scrollable */
    .dataTables_wrapper {
        position: relative;
    }
    .dataTables_scroll {
        position: relative;
        overflow: auto;
    }
    .dataTables_scrollHead {
        /* position: sticky; */
        position: static!important; 
        top: 0;
        z-index: 9999;
        /* background-color: white;  */
    }
    .dataTables_scrollBody {
        overflow: auto;
        /* height: 450px; */
    }

    .dataTable > thead{
        background: rgb(17, 28, 49) !important;
        color: white;
    }
    
    @media (min-width: 768px) {
        .custom-row > .custom-col {
            flex: 0 0 20%; /* Each column takes 20% of the row */
            max-width: 20%;
        }
    }

    .btn-twins{
        width: 100%;
        box-shadow: 1px 1px 5px 1px grey !important;
    }
    .btn-div{
        width: 15%;
        margin-right: 10px;
    }
    .btn-twin-header{
        display: flex;
    }
    @media only screen and (max-width: 600px) {
      .btn-twin-header {
        display: block;
      }
      .btn-div{
        width: 100%;
        margin-bottom: 10px;
      }
    }

 
</style>
<div class="m-content">

    <div class="row mb-3">
        <div class="col-md-12 btn-twin-header">
            <div class="btn-div">
                <a href="<?=site_url('admin/things/connect/manpower-planning');?>" class="btn btn-twins <?=$active_btn == 'planning' ? 'btn-success': 'btn-default';?> ">Manpower Planning</a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/things/connect/manpower-planning-report" class="btn  btn-twins <?=$active_btn == 'report' ? 'btn-success': 'btn-default';?>">Planning Report</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <!-- <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>

                            <h3 class="m-portlet__head-text">
                                Manpower Planning
                            </h3>
                        </div>
                    </div>
                </div> -->
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="m-portlet__body">
                <input type="hidden" name="shift_date" id="shift_date" value="<?=$fromdate ?? '';?>" >
                <input type="hidden" name="shift_id" id="shift_id" value="<?=$current_shift->shift_id ?? 0;?>" >
                <input type="hidden" name="module_id" id="module_id" value="<?=$module_id ?? 0;?>" >
                    <?php if(empty($active_shift_data)) : ?>
                        <form class="m-login__form m-form" action="<?=site_url('admin/things/connect/manpower-planning/store');?>" method="post">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                            <!-- <input type="hidden" name="shift_date" id="shift_date" value="<?=$fromdate ?? '';?>" > -->
                            <input type="hidden" name="shift_id" id="shift_id" value="<?=$current_shift->shift_id ?? 0;?>" >
                            <input type="hidden" name="module_id" id="module_id" value="<?=$module_id ?? 0;?>" >
                            <input type="hidden" name="shift_start" value="<?=$current_shift->start_time ?? "";?>" >
                            <input type="hidden" name="shift_end" value="<?=$current_shift->end_time ?? "";?>" >
                            <div class="row">
                                <div class="row col-md-12">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="">Shift Date : </label>
                                            <input type="text" class="form-control m-input" name="shift_date" value="<?=$fromdate ?? '';?>" readonly  >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group" >
                                            <label class="">Shift : </label>
                                            <input type="text" class="form-control m-input" name="shift_name" value="<?=$current_shift->shift_name ?? '';?>" readonly  >
                                        </div>
                                    </div>
                                </div>
                                <div class="row col-md-12">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Quality Incharge<span id="alert">*</span> : </label>
                                            <select class="form-control m-input" name="quality_incharg" required >
                                                <option value="">Select Quality Incharge</option>
                                                <?php if(!empty($quality_incharge)) : ?>
                                                    <?php foreach ($quality_incharge as $qkey => $qvalue) : ?>
                                                        <option value="<?=$qvalue->user_id;?>"><?=$qvalue->username;?></option>
                                                    <?php endforeach;?>
                                                <?php endif;?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <hr style="border: 1px solid #D3D3D3; width:100%;">
                                <div class="row col-md-12 mt-2">
                                    <p class="mt-4 mb-0" style="font-weight: bold;text-transform: uppercase;" ><strong>Supervisor</strong></p>
                                </div>
                                <hr style="border: 1px solid #D3D3D3; width:100%;">
                                <div class="row col-md-12">
                                    <?php if(!empty($line_list)) : ?>
                                        <?php foreach ($line_list as $lkey => $lvalue) : ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="mt-2"><?=$lvalue->line_name?> Supervisor<span id="alert">*</span> : </label>
                                                    <select class="form-control m-input" name="line_list[<?=$lvalue->line_id?>][]" required >
                                                        <option value="">Select Supervisor</option>
                                                        <option value="1000000001">No Manpower Planning</option>
                                                        <?php if(!empty($shift_incharge)) : ?>
                                                            <?php foreach ($shift_incharge as $skey => $svalue) : ?>
                                                                <option value="<?=$svalue->user_id;?>"><?=$svalue->username;?></option>
                                                            <?php endforeach;?>
                                                        <?php endif;?>
                                                    </select>
                                                </div>
                                            </div>
                                        <?php endforeach;?>
                                    <?php endif;?>
                                </div>
                                <hr style="border: 1px solid #D3D3D3; width:100%;">
                                <div class="row col-md-12 mt-2">
                                    <p class="mt-4 mb-0" style="font-weight: bold;text-transform: uppercase;" ><strong>Operator Planning On Machines</strong></p>
                                    <hr style="border: 1px solid #D3D3D3; width:100%;">
                                </div>
                                <div class="row col-md-12 custom-row">
                                    <?php if(!empty($machine_list)) : ?>
                                        <?php foreach ($machine_list as $mkey => $mvalue) : ?>
                                            <div class="col-md-2 custom-col">
                                                <div class="form-group">
                                                    <label class="mt-2"><?=$mvalue->location_name?><span id="alert">*</span></label>
                                                    <select class="form-control m-input machine-operator" name="machine_operators[<?=$mvalue->location_id?>][]" required >
                                                        <option value="">Select Machine Operator</option>
                                                        <option value="1000000001">No Manpower Planning</option>
                                                        <?php if(!empty($machine_operators)) : ?>
                                                            <?php foreach ($machine_operators as $okey => $ovalue) : ?>
                                                                <option value="<?=$ovalue->user_id;?>"><?=$ovalue->username;?></option>
                                                            <?php endforeach;?>
                                                        <?php endif;?>
                                                    </select>
                                                </div>
                                            </div>
                                        <?php endforeach;?>
                                    <?php endif;?>
                                </div>
                                <hr style="border: 1px solid #D3D3D3; width:100%;">
                                <div class="col-md-12 row">
                                    <div class="col-8 text-left"></div>
                                    <div class="col-4 text-right">
                                        <button type="Submit" class="btn btn-success">Submit</button>
                                        <a href="<?=site_url('admin/things/connect/manpower-planning');?>" class="btn btn-secondary"> Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    <?php endif;?>
                </div>
                <?php if(!empty($active_shift_data)) : ?>
                <div class="m-portlet__body pt-0">
                    <!--begin: Datatable -->
                    <div class="table-responsive">
                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Shift Date</th>
                                    <th>Shift</th>
                                    <th>Star Time</th>
                                    <th>End Time</th>
                                    <th>Quality Incharge</th>
                                    <th>Line No.</th>
                                    <th>Supervisor</th>
                                    <th>Machine</th>
                                    <th>Operator</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!--end: Datatable -->
                </div>
                <?php endif;?>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<style>
    .custom-button{
        background: rgb(230 15 15) !important;
    }

    div.dt-button > .custom-button{
        background: rgb(230 15 15) !important;
    }

</style>
<script type="text/javascript">

    $(".machine-operator").select2({});

    <?php if(empty($current_hour)) : ?>
        alert("Shift Data Not found!");
    <?php endif;?>

    // defualt datatable load
    $(document).ready(function() {

        <?php if(!empty($active_shift_data)) : ?>
            ajaxTableLoad();
        <?php endif;?>
    });

    var manpower_id = `<?=(isset($manpower_planning_id) && $manpower_planning_id > 0 ? $manpower_planning_id : 0)?>`;

    var buttons = [
        {
            extend: 'excel', // Default Excel button
            text: 'Export Excel'
        }
    ];

    // Check if manpower_id is greater than 0
    if (manpower_id > 0) {
        // Add the custom button to the buttons array if the condition is met
        buttons.push({
            text: 'Delete All', // Custom button text
            action: function (e, dt, node, config) {

                if (confirm("If you proceed, all the planning for operators will be permanently deleted.\n This action cannot be undone.\n Are you sure you want to continue ?")) {
                    window.location.href = site_url + 'admin/things/connect/manpower-planning/delete/'+manpower_id;
                }

                // Redirect to a specific URL
            },
            className: 'btn btn-primary custom-button'
        });
    }
    function ajaxTableLoad(is_filter = null) {
        var edit_url = site_url + "admin/things/connect/manpower-planning/edit";
        var fromdate = $("#shift_date").val();
        var module_id = $("#module_id").val();
        var shift_id = $("#shift_id").val();
        // $('#sample_1').DataTable().destroy();
        $('#sample_1').dataTable({
            scrollY: '500px', /* Adjust as needed */
            scrollX: true,
            scrollCollapse: true,
            order: [],
            dom: 'lBfrtip',
            scrollX: true,
            buttons: buttons,
            // pageLength: 50,
            pageLength: -1,
            paging: false,
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/things/connect/manpower-planning/filter',
                'data': function(data) {
                    data.fromdate = fromdate,
                    data.module_id = module_id,
                    data.shift_id = shift_id
                }
            },
            'columns': [
                
                {data: 'shift_date'},
                {data: 'shift_name'},
                {data: 'start_time'},
                {data: 'end_time'},
                {data: 'quality_incharge'},
                {data: 'line_name'}, //line 
                {data: 'shift_supervisor'}, // line incharge
                {data: 'location_name'},
                {data: 'machine_operator'},
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        // html_action += `<a href="${plan_url}${detail.location_id}?type=p-role" class="btn btn-blueButton ml-2 mb-2" title="Add Plan" >Add Plan</a>`;
                        if(detail.man_power_count <= 1){
                            html_action += `<a href="${edit_url}/${detail.id}/${shift_id}" class="btn" title="Edit Manpower Planning" ><i class="flaticon-edit-1 editUserBtn control_icons" title="Edit"></i></a>`;
                        }
                        return html_action;
                    },
                },
            ]
        });
    }

    // machine operatore validation 
    // document.addEventListener("DOMContentLoaded", function () {
    //     const allDropdowns = document.querySelectorAll(".machine-operator");

    //     allDropdowns.forEach(dropdown => {
    //         dropdown.addEventListener("change", function () {
    //             const selectedValues = [];

    //             // Get all selected values
    //             allDropdowns.forEach(dd => {
    //                 if (dd.value && dd.value != '1000000001') {
    //                     selectedValues.push(dd.value);
    //                 }
    //             });

    //             // Update options for all dropdowns
    //             allDropdowns.forEach(dd => {
    //                 const currentValue = dd.value;
    //                 const options = dd.querySelectorAll("option");

    //                 options.forEach(option => {
    //                     if (selectedValues.includes(option.value) && option.value !== currentValue) {
    //                         option.style.display = "none"; // Hide selected options
    //                     } else {
    //                         option.style.display = "block"; // Show unselected options
    //                     }
    //                 });
    //             });
    //         });
    //     });
    // });

    document.addEventListener("DOMContentLoaded", function () {
        $(".machine-operator").select2(); // Initialize Select2

        function updateDropdowns() {
            const selectedValues = [];

            // Collect all selected values except default (1000000001)
            $(".machine-operator").each(function () {
                const val = $(this).val();
                if (val && val !== "1000000001") {
                    selectedValues.push(val);
                }
            });

            // Update options for all dropdowns
            $(".machine-operator").each(function () {
                const currentValue = $(this).val();
                $(this).find("option").each(function () {
                    const optionValue = $(this).val();
                    if (selectedValues.includes(optionValue) && optionValue !== currentValue) {
                        $(this).prop("disabled", true); // Disable selected options
                    } else {
                        $(this).prop("disabled", false); // Enable unselected options
                    }
                });
            });

            // Refresh Select2
            $(".machine-operator").select2();
        }

        $(".machine-operator").on("change", function () {
            updateDropdowns();
        });
    });
</script>
