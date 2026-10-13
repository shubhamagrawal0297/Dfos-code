<style type="text/css">
    .select2-dropdown {
        z-index: 1050 !important;
    }

    .select2-container {
        width: 100% !important;
      
    }
    .select2-search__field {
        width: 100px;
    }
    table#plantlisttable { padding: 0 15px; }
    .addNewRowDiv { border-top: 1px solid #E1E2E9; padding: 20px; }
</style>
<form class="m-form m-form--fit" id="submit_map" action="<?= site_url('admin/user/UserController/mapPlantStore_new'); ?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="user_id" value="<?= $user_id; ?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">
                        User Name 
                    </label>
                    <input class="form-control m-input" type="text" id="firstName" value="<?= $user_data->firstname. " " . $user_data->lastname; ?>"disabled>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Site Filter</label>
                    <select class="form-control select2" id="site_id_map" style="width: 100%;" multiple <?= !$user_data->site_id ? 'disabled' : ''; ?>>
                        <?php
                        if ($user_data->site_id) :
                            $assigned_sites_ex = explode(',', $assigned_data->sites_assigned) ?? array();
                            foreach ($sites as $key => $value) :
                                /*if($value->site_id != $user_data->site_id){
                                    continue; //@kiran@28012026 - Only show the site where user is assigned
                                }*/
                        ?>
                                <option value="<?= $value->site_id; ?>" <?= in_array($value->site_id, $assigned_sites_ex) ? 'selected' : ''; ?>><?= $value->site_name; ?></option>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 pl-2 pr-2">
        <div class="table-responsive">
            <table class="table" id="plantlisttable">
                <thead>
                    <tr>
                        <!-- <th style="width:35%;">Plants</th>
                        <th style="width:45%;">Area</th>
                        <th style="width:20%;">Line</th>
                        <th>Action</th> -->
                        <th class="col-md-3">Plants</th>
                        <th class="col-md-4">Area</th>
                        <th class="col-md-4">Line</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i_count = 0;
                    foreach ($user_plants as $userplant) :
                        $plant_data = $this->Sitefunction->fetchData("plants", array("plant_id" => $userplant->plant_id), "plant_id,plant_name")[0] ?? "";
                        $area_list = $this->User->departmentList_plant_wise($userplant->plant_id);
                        $i_count++;
                    ?>
                        <tr>
                            <td>
                                <select name="plant_ids[]" class="form-control plant_id" style="min-width:220px; overflow-x:auto;">
                                <option value="">Select Plant</option>
                                    <?php foreach($all_plants as $all_plant){ ?>
                                        <!-- <option value="<?= $plant_data->plant_id; ?>" selected style="min-width:220px; overflow-x:auto;" ><?= $plant_data->plant_name; ?></option> -->
                                        <option value="<?= $all_plant->plant_id; ?>" <?=($all_plant->plant_id == $plant_data->plant_id ? 'selected':'')?> style="min-width:220px; overflow-x:auto;" ><?= $all_plant->plant_name; ?></option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control area_ids" name="area_ids[]" multiple>
                                    <?php $all_area = array();
                                    foreach ($area_list as $area) :
                                        $all_area[] = $area->department_id;
                                    ?>
                                        <option value="<?= $area->department_id; ?>" <?=(is_array($selected_area) && in_array($area->department_id, $selected_area)) ? 'selected' : ''; ?>><?= $area->department_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="m-checkbox-inline mt-1">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" id="checkAllArea_<?= $i_count; ?>" name="checkAllArea_<?= $i_count; ?>">Select All
                                        <span></span>
                                    </label>
                                </div>
                            </td>
                            <td>
                                <select class="form-control line_ids" name="line_ids[]" multiple>
                                    <?php
                                    $line_list = $this->User->lineList_department_wise($all_area);
                                    // echo $this->db->last_query();
                                    foreach ($line_list as $line) : ?>
                                        <option value="<?= $line->line_id; ?>" <?=(is_array($selected_line) && in_array($line->line_id, $selected_line)) ? 'selected' : ''; ?>><?= $line->line_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="m-checkbox-inline mt-1">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" id="checkAllLine_<?= $i_count; ?>" name="checkAllLine_<?= $i_count; ?>">Select All
                                        <span></span>
                                    </label>
                                </div>
                            </td>

                            <td><i style="float: left;cursor: pointer;" class="ml-3 remove_kpi" data-id="<?= $userplant->id; ?>" data-id2="<?= $userplant->plant_id; ?>">×</i></td>
                        </tr>
                    <?php
                    endforeach;
                    ?>
                    <tr>
                        <td>
                            <select name="plant_ids[]" class="form-control plant_ids" style="min-width:220px; overflow-x:auto;">
                                <option value=""></option>
                            </select>
                        </td>
                        <td>
                            <select class=" form-control area_ids" name="area_ids[]" id="area_id1" multiple>
                            </select>
                            <div class="m-checkbox-inline mt-1">
                                <label class="m-checkbox m-checkbox--brand">
                                    <input type="checkbox" id="checkAllArea_<?= $i_count + 1; ?>" name="checkAllArea_<?= $i_count + 1; ?>">Select All
                                    <span></span>
                                </label>
                            </div>
                        </td>
                        <td>
                            <select class="form-control line_ids" name="line_ids[]" id="line_id1" multiple>
                            </select>
                            <div class="m-checkbox-inline mt-1">
                                <label class="m-checkbox m-checkbox--brand">
                                    <input type="checkbox" id="checkAllLine_<?= $i_count + 1; ?>" name="checkAllLine_<?= $i_count + 1; ?>">Select All
                                    <span></span>
                                </label>
                            </div>
                        </td>
                        <td>
                            <i style="float: left;cursor: pointer;" class="ml-3 remove_kpi" id="1">×</i>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="addNewRowDiv">
                <!-- <strong style="text-decoration: underline;cursor: pointer;" class="addNewRow">Add New Value</strong> -->
                 <button type="button" class="btn btn-add addNewRow"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script type="text/javascript">
    $('#site_id_map').select2({
        placeholder: "Select Site"
    });
    $('.area_ids').select2({
        placeholder: "Select Area"
    });
    $('.line_ids').select2({
        placeholder: "Select Line"
    });
    // $('.plant_id').select2({
    //     placeholder: "Select Plant",
    //     dropdownParent: $("#maparea")
    // });
    // $('.plant_ids').select2({
    //     placeholder: "Select Plant",
    //     dropdownParent: $("#maparea")
    // });
</script>
<script type="text/javascript">
    $("#submit_map").submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: 'post',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function() {
                $('#sample_1').DataTable().ajax.reload(null, false);
                $('#maparea').modal('hide');
            }
        });
    });
</script>
<script type="text/javascript">
    $("#plantlisttable").on('click', '.remove_kpi', function() {
        var id = $(this).attr("data-id");
        var plant_id = $(this).attr("data-id2");
        // var indexid = $(this).attr("id");
        const table = document.getElementById("plantlisttable");
        const table_count = table.rows.length;
        // if (indexid == 1) {
        //     alert("You can't delete default node");
        //     return false;
        // }

        if (table_count < 3) {
            alert("You can't delete default node");
            return false;
        }
        if (typeof id != 'undefined' && id != '' && typeof plant_id != 'undefined' && plant_id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_kpi(id, plant_id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function delete_kpi(id, plant_id) {
        var user_id = "<?= $user_id; ?>";
        $.ajax({
            type: 'get',
            url: site_url + "admin/user/UserController/delete_user_plant",
            data: {
                id: id,
                plant_id: plant_id,
                user_id: user_id
            },
            success: function(data) {

            }
        });
    }
</script>
<script type="text/javascript">
    // @maulik-14082024 - keep already added plant when select new sites
    $("#site_id_map").change(function(e) {
        var site_ids = $("#site_id_map").val();
        var selected_plants = $(".plant_ids").val();
        $.ajax({
            url: site_url + "admin/settings/infra/infraSettings/PlantController/plantListAjaxMultiple",
            type: 'GET',
            data: {
                site_ids: site_ids
            },
            timeout: 20000,
            dataType: "json",
            success: function(data) {
                var $select_line = $(".plant_ids");
                $select_line.empty(); // Clear existing options
                $select_line.append("<option value='0'>Select Plant</option>");
                $.each(data, function(key, value) {
                    var isSelected = selected_plants.includes(value.plant_id.toString()) ? 'selected' : '';
                    $select_line.append("<option value=\"" + value.plant_id + "\" " + isSelected + ">" + value.plant_name + "</option>");
                });
            }
        });
    }).trigger('change');

    // $("#site_id_map").change(function(e) {
    //     var site_ids = $("#site_id_map").val();
    //     $.ajax({
    //         url: site_url + "admin/settings/infra/infraSettings/PlantController/plantListAjaxMultiple",
    //         type: 'GET',
    //         data: {
    //             site_ids: site_ids
    //         },
    //         timeout: 20000,
    //         dataType: "json",
    //         success: function(data) {
    //             var $select_line = $(".plant_ids");
    //             $select_line.empty();
    //             $select_line.append("<option value='0'>Select Plant</option>");
    //             $.each(data, function(key, value) {
    //                                     $select_line.append("<option value=\"" + value.plant_id + "\">" + value.plant_name + "</option>");
    //             });
    //         }
    //     });
    // }).trigger('change');


    $("#plantlisttable").on('change', '.plant_ids , .plant_id', function(e) {
        e.preventDefault();
        var plant_id = $(this).val();
        var $select_line = $(this).parent().parent().find('.area_ids');
        // add select_line_1  #vipin@16Dec2023
        var select_line_1 = $(this).parent().parent().find('.line_ids');
        $.ajax({
            url: site_url + "admin/settings/infra/infraSettings/DepartmentController/departmentListAjaxNew",
            type: 'GET',
            data: {
                plant_id: plant_id
            },
            timeout: 20000,
            dataType: "json",
            success: function(data) {
                select_line_1.empty();
                // select_line_1.append("<option value=''></option>");
                $select_line.empty();
                // $select_line.append("<option value=''></option>");
                $.each(data, function(key, value) {
                    $select_line.append("<option value=\"" + value.department_id + "\" >" + value.department_name + "</option>");
                });
            },
            error: function(request, error) {
                alert("Request: " + JSON.stringify(request));
            }
        });
    });

    $("#plantlisttable").on('change', '.area_ids', function(e) {
        e.preventDefault();
        var area_id = $(this).val();
        var $select_line = $(this).parent().parent().find('.line_ids');
        $.ajax({
            url: site_url + "admin/settings/infra/infraSettings/LineController/lineListAjaxNew",
            type: 'POST',//get to post @kiran@29042024-URI's too long issue resolved
            data: {
                area_id: area_id
            },
            timeout: 20000,
            dataType: "json",
            success: function(data) {
                $select_line.empty();
                // $select_line.append("<option value=''></option>");
                $.each(data, function(key, value) {
                    $select_line.append("<option value=\"" + value.line_id + "\" >" + value.line_name + "</option>");
                });
            },
            error: function(request, error) {
                alert("Request: " + JSON.stringify(request));
            }
        });
    });
</script>
<script type="text/javascript">
    var q_countar = "<?= count($user_plants) + 1; ?>";
    $(".addNewRow").click(function(e) {
        q_countar = parseInt(q_countar) + 1;
        const table = document.getElementById("plantlisttable");
        const lastRow = table.rows[table.rows.length - 1];
        const clonedRow = lastRow.cloneNode(true);
        $elementToUpdate = clonedRow.querySelector('.remove_kpi');
        $elementToUpdate.setAttribute('id', q_countar);
        $(clonedRow).find("td:eq(1)").remove();
        $(clonedRow).find("td:eq(1)").remove();
        $(`<td>
            <select class="form-control area_ids" name="area_ids[]" id="area_id${q_countar}" multiple >
            </select>
             <div class="m-checkbox-inline mt-1">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" id="checkAllArea_${q_countar}" name="checkAllArea_${q_countar}">Select All
							<span></span>
						</label>
					</div>
        </td><td>
            <select class="form-control line_ids" name="line_ids[]" id="line_id${q_countar}"  multiple >
            </select>
            <div class="m-checkbox-inline mt-1">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" id="checkAllLine_${q_countar}" name="checkAllLine_${q_countar}">Select All
							<span></span>
						</label>
					</div>
        </td>`).insertAfter($(clonedRow).find("td:eq(0)"));
        $(clonedRow).find('.plant_ids').val('0').trigger('change');
        console.log(clonedRow);

        //start@mitesh@14082025
        $(clonedRow).find('select[name="plant_ids[]"]').each(function() {
            if ($(this).hasClass("select2-hidden-accessible") && $(this).data('select2')) {
                $(this).select2('destroy');
            }
            $(this).next('.select2').remove(); // remove generated container
        });

        // Initialize Select2 fresh only for cloned select
        $(clonedRow).find('select[name="plant_ids[]"]').select2({
            placeholder: "Select plant",
            allowClear: true
        });
        //end@mitesh@14082025

        // table.appendChild(clonedRow);
        $("#plantlisttable tbody").append(clonedRow);
        $('#area_id' + q_countar).select2({
            placeholder: "Select Area"
        });

        $('#line_id' + q_countar).select2({
            placeholder: "Select Line"
        });
        // $('.plant_ids').select2({
        //     placeholder: "Select Plant",
        //     dropdownParent: $("#maparea")
        // });
        //.next(".select2-container").css("max-width", "250px");;;
        $(".select2-search__field").css("width", "100px");

        // Add this inside your $(".addNewRow").click function:
        $(clonedRow).find('input[type="checkbox"]').prop('checked', false); 
        $(clonedRow).find('select').val(null).trigger('change'); // Clear any inherited selections
    });

    $(document).on('change', '[id^="checkAllArea_"], [id^="checkAllLine_"]', function() {
        // 1. Determine if this is a "Plant" or "Area" checkbox
        const isArea = this.id.includes('Area');
        
        // 2. Find the closest table row (tr)
        const $row = $(this).closest('tr');
        
        // 3. Find the corresponding select2 dropdown in the same row
        const $select = isArea ? $row.find('.area_ids') : $row.find('.line_ids');
        
        if ($(this).is(':checked')) {
            // Select all options
            $select.find('option').prop('selected', true);
        } else {
            // Deselect all options
            $select.find('option').prop('selected', false);
        }
        
        // 4. Trigger the 'change' event so Select2 updates visually
        $select.trigger('change');
    });
</script>