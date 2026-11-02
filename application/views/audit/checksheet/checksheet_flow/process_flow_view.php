<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$process_flow_type = $this->input->get('type');
$this->load->view("layout/header");

//@Nilesh@24122025#RemarkDynamicLabel
$remarkDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
    array(
        'labelKey' => 'label_clone_remark',
        'module_id' => $this->module_id
    )
);
?>

<style type="text/css">
   .dt-buttons{
        right: 0 !important;
   }
   .dataTables_filter {
        float: right !important;
        text-align: right !important;
        /* position: absolute; */
        /* right: 160px; */
    }

    #sample_1 tbody td {
        max-width: 500px;
        min-width: 150px;
        white-space: normal;
    }
</style>
<div class="m-content" >
    <div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
            <div class="col-4 pl-0 hidden" style="display: flex; position: absolute; maragin-top: -22px; z-index: 1;">
                <div class="form-group col-md-8 pl-0 mb-0 moduleSelect">
                    <a href="<?=site_url();?>admin/process/flow/create/new?type=iot" id="processFlow" class="btn btn-white hidden" style="width:auto;" ><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Create Workflow</a>
                </div>
            </div>
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display hidden" style="width:100%">
                <thead>
                    <tr>
                        <th id="maxCol" >Controls</th>
                        <th id="maxCol" >Alarm Name</th>
                        <th>Status</th>
                        <th>Parameter</th>
                        <th>Parameter Type</th>
                        <th>Resource</th>
                        <th>Users</th>
                        <th>Approver</th>
                        <th><?=$remarkDynamicName->label_name?$remarkDynamicName->label_name:'Clone Remark';?></th>
                        <?php if($user_role == 2) : ?>
                            <th>Send To Master</th>
                        <?php endif; ?>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($alarm_list){
                            foreach ($alarm_list as $key => $value) {
                                $alarm_approvers = "";
                                if($value->approver_users){
                                    $user_object = $this->ChecksheetModel->getSelectedChecksheetUser($value->approver_users);
                                    $alarm_approvers = $user_object->name;
                                }
                    ?>
                    <tr>
                        <td id="maxCol">

                            <?php 
                            $new_url = "new";
                            if($flowview){
                                $new_url="new";
                            }
                            ?>

                            <!-- <a class="btn action_btn" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?alarm_id=<?=$value->alarm_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a> -->
                            <!-- <a class="btn action_btn" href="<?=site_url();?>admin/alarm/delete/<?=$value->alarm_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a> -->

                            <!-- <a class="btn action_btn config-btn " rel="<?=$value->alarm_id;?>" data-id="<?=$value->alarm_process_status;?>" href="javascript:void(0)" title="Status Config" ><i class="fa fa-cog batch_setting deleteIcon control_icons ml-2"></i></a> -->

                            <!-- <a class="btn btn-primary addClosureForm" rel="<?=$value->alarm_id;?>" data-rel="<?=$value->alarm_name;?>" style="color:white;">Closure form</a> -->

                            <div class="d-flex">

                            <a class="mr-2" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?alarm_id=<?=$value->alarm_id;?>" title="Edit"><img src="<?= site_url(); ?>/assets/image_used/data-2.svg"  width="16px" ></a>

                            <a class="mr-2" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" href="<?=site_url();?>admin/alarm/delete/<?=$value->alarm_id;?>" onclick="return confirm('Are you sure want to delete?')" title="Delete"><img src="<?= site_url(); ?>/assets/image_used/Delete.svg"  width="16px" ></a>

                            <?php
                                if($value->parameter_type == 'boolean'){ ?>
                                    <a class="mr-2" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" href="<?=site_url();?>admin/booleanList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><img src="<?= site_url(); ?>/assets/image_used/notification-status.svg"  width="16px" ></a>

                                <?php }else if($value->parameter_type == 'counter') { ?>
                                    <a class="mr-2" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" href="<?=site_url();?>admin/counterList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><img src="<?= site_url(); ?>/assets/image_used/command.svg"  width="16px" ></a>

                            <?php }else if($value->parameter_type == 'analog'){ ?>
                                    <a class="mr-2" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" href="<?=site_url();?>admin/temperatureList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><img src="<?= site_url(); ?>/assets/image_used/clock.svg"  width="16px" ></a>
                            <?php } ?>

                            <a href="javascript:void(0)" class="mr-2" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" onclick="openChecksheetModal(<?=$value->alarm_id;?>,'<?=$value->alarm_name;?>')" title="Clone Checksheet"><img src="<?= site_url(); ?>/assets/image_used/document-copy-gray.svg"  width="16px" ></a>

                            <a class="mr-2 config-btn" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" href="javascript:void(0)"  rel="<?=$value->alarm_id;?>" data-id="<?=$value->alarm_process_status;?>" title="Status Config"><img src="<?= site_url(); ?>/assets/image_used/checksheet-control.svg"  width="16px" ></a>

                            <a class="mr-2 addClosureForm" rel="<?=$value->alarm_id;?>" data-rel="<?=$value->alarm_name;?>" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" href="javascript:void(0)" title="Closure form"><img src="<?= site_url(); ?>/assets/image_used/calendar-edit.svg"  alt="Closure form Image" width="16px" ></a>

                            </div>
                            <!-- <a class="btn action_btn" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?alarm_id=<?=$value->alarm_id;?>"><i class="fa fa-eye" title="View"></i></a> -->
                        </td>
                        <td id="maxCol" >
                            <?php if (strlen($value->alarm_name) > 100){ ?>
                                <span class="full-content" id="fullCont<?=$key;?>" style="display:none;" ><?=$value->alarm_name ?> <a href="javascript:void(0)" class="read-less" rel="<?=$key;?>" >Read Less</a></span>

                                <span class="content" id="fixCont<?=$key;?>"  ><?= substr($value->alarm_name, 0, 100) ?> 
                                <a href="javascript:void(0)" class="read-more" rel="<?=$key;?>" >Read More</a></span>

                            <?php }else { ?>
                                <span><?=$value->alarm_name ?></span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if($value->alarm_process_status == 0) : ?>
                                <a href="javascript:void(0)" class="btn btn-status expired-color">Draft</a>
                            <?php endif;?>
                            <?php if($value->alarm_process_status == 1) : ?>
                                <a href="javascript:void(0)" class="btn btn-status active-color">Accepted</a>
                            <?php endif;?>
                            <?php if($value->alarm_process_status == 2) : ?>
                                <a href="javascript:void(0)" class="btn btn-status stopped-color">Rejected</a>
                            <?php endif;?>
                            <?php if($value->alarm_process_status == 3) : ?>
                                <a href="javascript:void(0)" style="width: auto;" class="btn btn-status send-acceptence-color">Cloned from Library</a>
                            <?php endif;?>
                        </td>
                        <td><?=$value->parameter_name;?></td>
                        <td><?=strtoupper($value->parameter_type);?></td>
                        <td><?=$value->resource_name;?></td>
                        <td><?=$value->user_name;?></td>
                        <td><?=$alarm_approvers;?></td>
                        <td><?=$value->clone_remark;?></td>
                        <?php if($user_role == 2) : ?>
                            <?php if($value->is_sendtomaster == 0){?>
                            <td>
                                <a href="javascript:void(0)" style="color:#5670F1;background-color:#E4E8FD;    border-color: #E4E8FD;" class="btn btn-warning mb-2 send-to-master"  data-alaram-id="<?=$value->alarm_id;?>" data-user-id="<?=$login_id;?>" data-base-url="<?=base_url();?>"><img src="<?= site_url(); ?>/assets/image_used/send-2.svg" class="mr-2"  width="16px" >Send To Library</a>
                            </td>
                            <?php }else{ ?>
                                <td>
                                <a href="javascript:void(0)" style="color:#5670F1;background-color:#E4E8FD;    border-color: #E4E8FD;" class="btn btn-warning font-weight-bold send-to-master" data-alaram-id="<?=$value->alarm_id;?>" data-user-id="<?=$login_id;?>" data-base-url="<?=base_url();?>" ><img src="<?= site_url(); ?>/assets/image_used/send-2.svg" class="mr-2"  width="16px" >Re-Send To Library</a>
                            </td>

                            <?php } ?>
                        <?php endif; ?>

                        <td><?=date('d-m-Y H:i:s',strtotime($value->created_at));?></td>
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

<!-- @Nilesh@23042025 workflow status change model -->
<div class="modal fade" id="workflowApproval" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Change workflow status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pb-0"> 
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group m-form__group ">
                                <span>How do you want to proceed with this workflow?</span> 
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group m-form__group">
                                <div class="m-radio-list">
                                    <label class="m-radio d-block mb-1">
                                        <input type="radio" name="workflow_status" value="0">
                                        Draft
                                        <span></span>
                                    </label>
                                    <label class="m-radio d-block mb-1">
                                        <input type="radio" name="workflow_status" value="1" >
                                        Accepted
                                        <span></span>
                                    </label>
                                    <label class="m-radio d-block mb-1">
                                        <input type="radio" name="workflow_status" value="2" >
                                        Rejected
                                        <span></span>
                                    </label>
                                    <label class="m-radio d-block mb-1">
                                        <input type="radio" name="workflow_status" value="3" >
                                        Cloned from Library
                                        <span></span>
                                    </label>
                                </div>
                                <!-- end -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12 statusSubmit">
                                <button type="Submit" class="btn btn-success" onClick="submitWorkflowStatus(<?=$value->alarm_id; ?>)">
                                    Submit
                                </button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- Map Form model -->
<div class="modal fade" id="mapForm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Map Form : <span class="alarmTitle"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mapFormData"></div>
            </div>
        </div>
    </div>
</div>
<!-- End Map Form -->
<!-- @Nilesh@23122025 - Clone checksheet modal -->
<div class="modal hide fade" role="dialog" aria-labelledby="clone_chesheet_modal" aria-hidden="true" id="clone_chesheet_modal" data-backdrop="static" data-keyboard="false" aria-modal="true">
    <div class="modal-dialog modal-md">
        <form action="<?= site_url('admin/audit/ChecksheetController/cloneChecksheet'); ?>" method="post" id="versionCopy">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            <div class="modal-content modal-content-560width">
                <div class="modal-header" style="padding-left: 26px;padding-bottom: 5px;padding-top: 13px;">
                    <h3 class="modal-title" style="word-break: break-word;">
                        <span class="clonning_checksheet_name"></span>
                    </h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -9px;font-weight: bold;margin-right: -21px;">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="m-portlet__body">
                        <input type="hidden" name="checksheet_id">
                        <p class="clone-text">Cloning of the complete workflow</p>
                        <div class="mt-4">
                            <div class="form-group mt-4 selectOptionFD">
                                <label for="select_option" class="select_option">Select Option<span style="color:red;">*</span></label>
                                <select class="form-control" name="select_option" id="select_option" style="width:100%">
                                    <option value="0">Select Option</option>
                                    <option value="with_resource">With Resource</option>
                                    <option value="without_resource">Without Resource</option>
                                </select>
                                <div class="select_error"></div>
                            </div>
                            <div class="remarkFD">
                                <label class="form-group remark" for="remark"><?=$remarkDynamicName->label_name?$remarkDynamicName->label_name:'Clone Remark';?> <span style="color:red;">*</span></label>
                                <textarea class="form-control" rows="2" name="remark" id="remark"></textarea>
                                <div class="remark_error"></div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">
                                        Clone
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!--/ Clone checksheet modal -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<style>
    .dataTables_wrapper .dataTables_filter {
        float: right !important;
        text-align: right !important;
    }
    .dataTables_filter input {
        background: url("<?=site_url();?>assets/image_used/Search.svg") no-repeat 10px center;
        padding-left: 35px; /* space for icon */
        width: 250px;
    }
</style>

<script type="text/javascript">
    <?php if(!empty($process_flow_type) && $process_flow_type == 'iot'){ ?>
        var process_flow_type = 'iot';
    <?php }else{ ?>
        var process_flow_type = 'checksheet';
    <?php }?>
</script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbppFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script>
  (function() {

    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });

  })();
</script>
<script type="text/javascript">

    $('#sample_1').dataTable({
        order: [],
        dom: 'fBrtlip',
        // dom: '<"d-flex justify-content-between align-items-center mb-2"Bf>rtlip',
        scrollX: true,
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel'
            },
        ],
        "language": {
            "search": "",  // removes the "Search:" label
            "searchPlaceholder": "Search", // keeps only placeholder
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 10,
        "lengthMenu": [10, 50, 100, 200, 500],
    });

    // $('#sample_1_wrapper ').prepend(
    //     '<a href="<?=site_url();?>admin/process/flow/create/new" id="processFlow" class="btn btn-white me-2">Create Workflow</a>'
    // );
</script>




<script type="text/javascript">
    $(document).on('click', '.addClosureForm', function(e){
        e.preventDefault();
        $(".alarmTitle").html($(this).attr("data-rel"));
        var alarm_id = $(this).attr("rel");
        if(alarm_id){
            $.ajax({
                url : site_url+"admin/audit/ChecksheetController/mapClosureForm",
                type : 'get',
                data : {alarm_id:alarm_id},
                success : function(data) {  
                    $(".mapFormData").html(data);
                    $("#mapForm").modal('toggle');
                }
            });
        }
    });

    $("#sample_1").on("click",".read-more", function(){
        var count = $(this).attr('rel');
        var fullcontent = "#fullCont"+count;
        var fixcontent = "#fixCont"+count;
        $(fixcontent).hide();
        $(fullcontent).show();
    })

    $("#sample_1").on("click",".read-less", function(){
        var count = $(this).attr('rel');
        var fullcontent = "#fullCont"+count;
        var fixcontent = "#fixCont"+count;
        $(fullcontent).hide();
        $(fixcontent).show();
    })

</script>

<script>
     $("#sample_1").on('click', '.send-to-master', function(e) {
        e.preventDefault();

        // Get data attributes from the button
        var $button = $(this);
        var alaramId = $button.data('alaram-id');

        // API endpoint and parameters
        var apiUrl = site_url + 'admin/audit/ChecksheetController/sendToMaster';
        var postData = {
            alaram_id: alaramId,
        };

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure want to send this workflow to master?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancel',
            confirmButtonText: 'Yes',
        }).then((result) => {
            if (result.isConfirmed) {
                // Make the API call
                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    data: postData,
                    dataType: 'json', // Ensure the response is parsed as JSON
                    success: function(response) {
                        if (response.success) {
                            // Swal.fire("Success!", response.message, "success");
                            Swal.fire({
                                title: "Success!",
                                text: response.message,
                                icon: "success"
                            }).then(() => {
                                location.reload();
                                // $('#sample_1').DataTable().draw();
                            });
                            $button.closest('td').html('');
                        } else {
                            Swal.fire("Error!", response.message, "error");
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire("Error!", error, "error");
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                Swal.fire("Error!", "No changes were made.", "error");
            }
        });

    });
</script>
<!-- @nilesh@23042025 workflow approval submmit button click function -->
<script>

    $("#sample_1").on('click', '.config-btn', function () {
        var alarmId = $(this).attr('rel');              // Get the alarm_id from rel
        var status = $(this).data('id');                // Get the current alarm_process_status

        // Uncheck all radio buttons first
        $('input[name="workflow_status"]').prop('checked', false);

        // Check the radio button that matches the current status
        $('input[name="workflow_status"][value="' + status + '"]').prop('checked', true);

        // Update the onClick for the submit button (optional if dynamic is needed)
        $('.statusSubmit button[type="submit"]').attr('onClick', 'submitWorkflowStatus(' + alarmId + ')');

        // Show the modal
        $('#workflowApproval').modal('show');
    });

    function submitWorkflowStatus(alarm_id) {
        var selectedStatus = $('input[name="workflow_status"]:checked').val();
        if (selectedStatus) {
            workflowStatus(selectedStatus, alarm_id);
        } else {
            alert('Please select a status.');
        }
    }
    function workflowStatus(status,alarm_id){ 
        // alert("alaram_id : "+ fvf_main_form_id + " Status : " + status);
        $.ajax({
            type: 'get',
            url: site_url + 'admin/audit/ChecksheetController/updateAlarmStatus',
            data: {
                status: status,
                alarm_id: alarm_id 
            },
            success: function(response) {
                console.log(response);
                location.reload();
            }
        });
    }
</script>
<!-- @Nilesh@23122025 - Improvement - We can give clone feature for iOT workflows -->
<script type="text/javascript">

    $(document).ready(function() {
        $('#versionCopy').on('submit', function() {
            // 1. Select the submit button
            var btn = $(this).find('button[type="submit"]');
            
            // 2. Disable it so it can't be clicked again
            btn.attr('disabled', true);
            
            // 3. Optional: Add a spinner or change text so the user knows it's working
            btn.html('<i class="fa fa-spinner fa-spin"></i> Cloning...');
            
            // Return true to allow the form to actually submit to the server
            return true; 
        });
    });
    /**
     * Opens the checksheet cloning modal with appropriate options 
     */
    function openChecksheetModal(checksheet_id, checkSheetName) {
        const modal = $("#clone_chesheet_modal");
        const selectOptionDropdown = $('#select_option');

        // Initialize modal with default state
        resetModalState();
        
        // Set common values
        modal.find(".clonning_checksheet_name").text(`Clone - ${checkSheetName}`);
        modal.find("input[name=checksheet_id]").val(checksheet_id);
        
        // Show the modal
        modal.modal("show");

         // Helper functions
        function resetModalState() {
            // Reset UI elements to default state
            // modal.find(".create_new_version").show();
            selectOptionDropdown.find('option').show();
        }
    }
</script>
<!-- @end -->