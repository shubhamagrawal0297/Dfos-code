<?php 
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="mb-3" style="text-align:right;">
        <a href="<?=site_url();?>admin/facilities/locked-dates" class="btn btn-primary">Add Locked Dates</a>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Facility Create
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/facilities/store">
                    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <?php if(isset($id)) { ?>
                        <input type="hidden" name="id" value="<?=$id;?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <div class="col-md-12">
                            <div class="row col-md-12">
                                <div class="col-md-12">
                                    <label for="example-email-input" class="form-label">
                                        Name<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($id) ? $edit_data->name : '';?>"  name="name" required="">
                                </div>
                                <div class="mt-3 col-md-6">
                                    <label><b>Booking Type</b></label>
                                    <br>
                                    <select class="form-label m-select2" id="bookingType" style="width:100%" name="bookingType" onchange="getOtherChecks()">
                                        <option <?=isset($id) && $edit_data->bookingType == '1' ? 'selected' : '';?> value="1">Is recurring</option>
                                        <option <?=isset($id) && $edit_data->bookingType == '2' ? 'selected' : '';?> value="2">Is continuous</option>
                                        <option <?=isset($id) && $edit_data->bookingType == '3' ? 'selected' : '';?> value="3">Is recurring weekly</option>
                                    </select>
                                    <!-- <input type="checkbox" name="is_recurring" class="checkbox" value="1" <?=!isset($id) ? 'checked' : '';?> <?=isset($id) && $edit_data->is_recurring ? 'checked' : '';?>>&nbsp;Is recurring
                                    <input type="checkbox" name="is_continuous" class="checkbox ml-3" value="1" <?=!isset($id) ? 'checked' : '';?> <?=isset($id) && $edit_data->is_continuous ? 'checked' : '';?> >&nbsp;Is continuous
                                    <input type="checkbox" name="is_recurring_weekly" class="checkbox" value="1"<?=isset($id) && $edit_data->is_recurring_weekly ? 'checked' : '';?>>&nbsp;Is recurring weekly -->
                                    
                                </div>
                                <div class="mt-3 col-md-6">
                                    <label><b>Filter Type</b></label>
                                    <br>
                                    <select class="form-control" id="is_filter_type" style="width:100%" name="is_filter_type">
                                        <option <?=isset($id) && $edit_data->is_filter_type == 0 ? 'selected' : '';?> value="0">None</option>
                                        <option <?=isset($id) && $edit_data->is_filter_type == 1 ? 'selected' : '';?> value="1">Today</option>
                                        <option <?=isset($id) && $edit_data->is_filter_type == 2 ? 'selected' : '';?> value="2">Next-2days</option>
                                        <option <?=isset($id) && $edit_data->is_filter_type == 3 ? 'selected' : '';?> value="3">Weekly</option>
                                    </select>
                                    <!-- <div class="radio">
                                        <input type="radio" class="checkbox" name="is_filter_type" value="3" <?=isset($id) && $edit_data->is_filter_type == 3 ? 'checked' : '';?>>&nbsp;Weekly&nbsp;&nbsp;
                                        <input type="radio" class="checkbox" name="is_filter_type" value="2" <?=isset($id) && $edit_data->is_filter_type == 2 ? 'checked' : '';?>>&nbsp;Next-2days&nbsp;&nbsp;
                                        <input type="radio" class="checkbox" name="is_filter_type" value="1" <?=isset($id) && $edit_data->is_filter_type == 1 ? 'checked' : '';?>>&nbsp;Today&nbsp;&nbsp;
                                        <input type="radio" class="checkbox" name="is_filter_type" value="0" <?=isset($id) && $edit_data->is_filter_type == 0 ? 'checked' : '';?>>&nbsp;None
                                    </div> -->
                                </div>
                                <div class="col-md-12">
                                    <div class="mt-3">
                                        <label><b>Other Checks</b></label>
                                        <br>
                                        <input type="checkbox" name="is_approver_question" class="checkbox" value="1" <?=isset($id) && $edit_data->is_approver_question ? 'checked' : '';?> title="Manual selection of approver at the time of booking creation (List approvers as a dropdown)">&nbsp;Is approver question
                                        <input type="checkbox" name="is_filter_show" class="checkbox ml-3" value="1" <?=isset($id) && $edit_data->is_filter_show ? 'checked' : '';?>>&nbsp;Is filter show
                                        <input type="checkbox" name="is_release_btn" class="checkbox ml-3" value="1" <?=isset($id) && $edit_data->is_release_btn ? 'checked' : '';?>>&nbsp;Is Release Button
                                        <input type="checkbox" name="is_approval_flow" class="checkbox ml-2" value="1" <?=!isset($id) ? 'checked' : '';?> <?=isset($id) && $edit_data->is_approval_flow ? 'checked' : '';?> title="This flag is used to enable manual approval for bookings. If the checkbox is unchecked, it means the auto-approval flow is enabled. ">&nbsp;Enable Approval Flow
                                        <input type="checkbox" name="is_time_show" class="checkbox ml-2" value="1" <?=!isset($id) ? 'checked' : '';?> <?=isset($id) && $edit_data->is_time_show ? 'checked' : '';?>>&nbsp;Is Time Show

                                    </div>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <label class="form-label">Users<span id="alert">*</span></label>
                                    <select class="form-control m-select2" id="users_id" name="users[]" multiple="" required>
                                        <?php foreach($users as $usr):?>
                                            <option value="<?=$usr->user_id;?>" 
                                                <?=isset($id) && is_array($edit_data->users_ar) && in_array($usr->user_id,$edit_data->users_ar) ? 'selected' : '';?>
                                            ><?=$usr->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <label class="form-label">Approvers<span id="alert">*</span></label>
                                    <select class="form-control m-select2" id="approvers_id" name="approvers[]" multiple="" required>
                                        <?php foreach($users as $apr):
                                            if($apr->user_type !='Approver')continue;
                                        ?>
                                            <option value="<?=$apr->user_id;?>" 
                                                <?=isset($id) && is_array($edit_data->approvers_ar) && in_array($apr->user_id,$edit_data->approvers_ar) ? 'selected' : '';?>
                                            ><?=$apr->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <!-- Coordinators assign view @kiran -->
                                <div class="col-md-6 mt-3">
                                    <label class="form-label">Coordinators</label>
                                    <select class="form-control m-select2" id="coordinator_id" name="coordinators[]" multiple="">
                                        <?php foreach($users as $crd):
                                            if($crd->user_type !='Approver')continue; ?>
                                            <option value="<?=$crd->user_id;?>" 
                                                <?=isset($id) && is_array($edit_data->coordinators_ar) && in_array($crd->user_id,$edit_data->coordinators_ar) ? 'selected' : '';?>
                                            ><?=$crd->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <div class="col-md-6 mt-3">
                                    <label class="form-label">Info Message</label>
                                    <textarea name="description" class="form-control"><?=isset($id) ? $edit_data->description : "";?></textarea>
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
                                    <a href="<?=site_url();?>admin/facilities" class="btn btn-secondary"> Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Users</th>
                        <th>Approvers</th>
                        <th>Add Questions</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($records as $row):?>
                    <tr>
                        <td><?=$row->name;?></td>
                        <td><?=$row->users_name;?></td>
                        <td><?=$row->approver_name;?></td>
                        <td><a href="<?=site_url();?>admin/facilities/questions/<?=$row->id;?>" class="btn btn-primary">Add Questions</a></td>
                        <td>
                            <a href="<?=site_url();?>admin/facilities?id=<?=$row->id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/facilities/delete/<?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                            &nbsp;
                            <a href="javascript:void(0)" class="user_map" rel="<?=$row->id;?>" title="User Email Notification"><i class="fa fa-sitemap editIcon"></i></a>
                        </td>
                    </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="user_email_map_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Facility Users Email Notification
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="user_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $("#sample_1").on("click", ".user_map", function(){
        var facility_id  = $(this).attr("rel");
        if(facility_id){
            $.ajax({
                type:'get',
                url: site_url+'admin/facility_reservations/FacilityController/get_users',
                data: { facility_id:facility_id },
                success:function(response){
                    $(".user_div").html(response);
                    $('#user_email_map_model').modal('toggle'); 
                }
            });
        }
    });
</script>

<script type="text/javascript">
    $('#approvers_id').select2({
        placeholder:"Select Approver"
    });
    $("#users_id").select2({
        placeholder: "Select Users"
    });
    //Coordiantor select2 id @kiran
    $('#coordinator_id').select2({
        placeholder:"Select Coordinator"
    });
    $('#bookingType').select2({
        placeholder:"Select Booking Type"
    });
    
    /*$('#is_filter_type').select2({
        placeholder:"Select Filter Type"
    });*///commented code @kiran@02022024
    getOtherChecks();
    function getOtherChecks() {
        var bookingType = $('#bookingType').val();
        if(bookingType == 3 || bookingType == 2){
            $('#is_filter_type').val(0);
            $("#is_filter_type option[value='1']").hide();
            $("#is_filter_type option[value='2']").hide();
            $("#is_filter_type option[value='3']").hide();
        }
        else
        {
            $("#is_filter_type option[value='1']").show();
            $("#is_filter_type option[value='2']").show();
            $("#is_filter_type option[value='3']").show();
        }
     }

</script>