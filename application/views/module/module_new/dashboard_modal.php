<?php 
    $mintime = !empty($dashboard_data) ? date("H:i:s a",strtotime($dashboard_data->start_at)) : '00:00:00'; 
    $maxtime = !empty($dashboard_data) ? date("H:i:s a",strtotime($dashboard_data->end_at)) : '00:00:00'; 
    $default_date = !empty($dashboard_data) ? date("Y-m-d",strtotime($dashboard_data->start_at)) : date('Y-m-d'); 
?>
<style type="text/css">
    .dataTables_wrapper{ margin-top: 0px !important; }
    #sample_2 th:nth-child(2), #sample_2 th:nth-child(3) { min-width: 150px; }
    input { height: 30px; }
    #sample_2 td:nth-child(6), #sample_2 td:nth-child(1), #sample_2 td:nth-child(4) { text-align: center; }
    .remove_kpi { filter: none; cursor: pointer; }
</style>
<form action="<?=site_url('admin/module/ModuleController/addModuleDashboard');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <div class="m-portlet__body">
        <label>
            <strong>Module :</strong> <?=$module->module_name;?>
        </label>
        <!-- <div class="col-md-12 table-responsive"> -->
            <table class="table table-bordered resourceTbl mb-0 mt-0" id="sample_2" style="width: 100% !important;">
                <thead>
                    <tr>
                        <th id="status">Status</th>
                        <th>Dashboard Name</th>
                        <th>Display Name</th>
                        <th>Background Color</th>
                        <th id="status">Order</th>
                        <th id="status">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($edit_data)) { ?>
                    <?php foreach ($edit_data as $key => $row) { ?>
                    <tr>
                        <td id="status">
                            <div class="m-form__group form-group">
                                <input type="hidden" name="id[]" value="<?=$row->id;?>">
                                <div class="m-checkbox-list">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" name="report_status[<?=$key;?>]" <?=$row->dashboard_status == 1 ? 'checked' : '';?> >
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                            <!-- <input type="hidden" name="id[]" value="<?=$row->id;?>">
                            <div class="form-group">
                                <input type="checkbox" name="report_status[<?=$key;?>]" <?=$row->dashboard_status == "1" ? "checked" : '';?> style="margin-top: 12px;" >
                            </div> -->
                        </td>
                        <td>
                            <select class="form-control m-input" name="dashboard_id[]">
                                <option value="">Select Dashboard</option>
                                <?php if(!empty($dashboard_list)) : ?>
                                    <?php foreach ($dashboard_list as $rkey => $rvalue) : ?>
                                        <option value="<?=$rvalue->dashboard_id;?>" <?=$row->dashboard_id == $rvalue->dashboard_id ? 'selected' : '';?>  ><?=$rvalue->dashboard_name;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control m-input" value="<?=$row->dashboard_disp_name != '' ? $row->dashboard_disp_name : '';?>" name="dashboard_disp_name[]" required >
                        </td>
                        <td>
                            <input type="color" value="<?=$row->dashboard_color != '' ? $row->dashboard_color : '#FFFFFF';?>" name="dashboard_back_color[]" required >
                        </td>
                        <td id="status">
                            <input type="number" class="form-control m-input" value="<?=$row->dashboard_order != '' ? $row->dashboard_order : '1';?>" min="1" name="dashboard_order[]" required >
                        </td>
                        <td id="status">
                            <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="remove_kpi" data-rel="checkboxOptionTable" data-id="<?=$row->id;?>" />
                            <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"></i> -->
                        </td>
                    </tr>
                    <?php } ?>
                    <?php }else { ?>
                    <tr>
                        <td id="status">
                            <div class="m-form__group form-group">
                                <input type="hidden" name="id[]" value="">
                                <div class="m-checkbox-list">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" name="report_status[]" >
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </td>
                        <td>
                            <select class="form-control m-input" name="dashboard_id[]" required >
                                <option value="">Select Dashboard</option>
                                <?php if(!empty($dashboard_list)) : ?>
                                    <?php foreach ($dashboard_list as $rkey => $rvalue) : ?>
                                        <option value="<?=$rvalue->dashboard_id;?>"><?=$rvalue->dashboard_name;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control m-input" value="" name="dashboard_disp_name[]" required >
                        </td>
                        <td>
                            <input type="color" value="#FFFFFF" name="dashboard_back_color[]" required >
                        </td>
                        <td id="status">
                            <input type="number" class="form-control m-input" value="1" min="1" name="dashboard_order[]" required >
                        </td>
                        <td id="status">
                            <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="remove_kpi" data-rel="checkboxOptionTable" data-id="" />
                            <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i> -->
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="row">
                <div class="col-12 mt-3">
                    <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                </div>
            </div>
        <!-- </div> -->
        <!-- <div class="col-md-12  group-btn" style="text-align: right;margin-top: 15px;">
            <strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
            <button type="Submit" class="btn btn-success">Submit</button>
        </div> -->
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success"> Submit </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    <?php if(!empty($dataList)) { ?>
        var q_countar = "<?=count($dataList);?>";
    <?php }else{ ?>
        var q_countar = 1;
    <?php } ?>
    var time_start = 'time_start';
    var time_end = 'time_end';
    $(".addNewRow").click(function(){
        q_countar++;
        // <td><input type="number" class="form-control m-input" value="0" name="sku_quantity[]" required ></td>
        var row_html = `<tr>
                            <td id="status">
                                <div class="m-form__group form-group">
                                    <input type="hidden" name="id[]" value="">
                                    <div class="m-checkbox-list">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="report_status[]" >
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input" name="dashboard_id[]" required >
                                    <option value="">Select Dashboard</option>
                                    <?php if(!empty($dashboard_list)) : ?>
                                        <?php foreach ($dashboard_list as $rkey => $rvalue) : ?>
                                            <option value="<?=$rvalue->dashboard_id;?>"><?=$rvalue->dashboard_name;?></option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control m-input" value="" name="dashboard_disp_name[]" required >
                            </td>
                            <td>
                                <input type="color" value="#FFFFFF" name="dashboard_back_color[]" required >
                            </td>
                            <td id="status">
                                <input type="number" class="form-control m-input" value="1" min="1" name="dashboard_order[]" required >
                            </td>
                            <td id="status">
                                <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="remove_kpi" data-rel="checkboxOptionTable" data-id="" />
                            </td>
                        </tr>`;

        $("#sample_2").append(row_html);
    });
    $("#sample_2").on('click','.remove_kpi',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_report(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_report(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteDashboard",
            data: {id:id},
            success: function (data) {

            }
        });
    }
</script>