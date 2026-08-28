<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
?>
<?php $this->load->view("layout/header");?>
<link href="<?=site_url();?>assets/css/email.multiple.css" rel="stylesheet" type="text/css" />
<!-- production -->
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption row" style="display: flex;">
                <div class="col-md-6">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / KPI Label
                        </h3>
                    </div>
                </div>
                <div class="col-md-6 text-right">
                    <a href="<?=site_url('admin/module/dashboard/label/edit/').$module_id?>" style="margin-top: 12px;" class="btn btn-success">Back</a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addMomLabel');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" id="module_id" name="module_id" value="<?=$module_id;?>">
                <table id="sample_1" class="table-bordered display">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Default Label</th>
                            <th>KPI Label</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(!empty($kpiLabels)){
                            $e_counter = 0;
                            foreach ($kpiLabels as $key => $row) {
                                $e_counter++;
                        ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="hidden" name="id[<?=$key;?>]" value="<?=(!empty($row->id) ? $row->id : '');?>" >
                                <input type="hidden" name="edit_id[<?=$key;?>]" value="<?=(!empty($row->edit_id) ? $row->edit_id : '');?>" >
                                <input type="hidden" name="label_type[<?=$key;?>]" value="<?=(!empty($row->label_type) ? $row->label_type : '');?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[<?=$key;?>]" <?=(!empty($row->edit_status) && $row->edit_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_name) ? $row->label_name : '');?>" name="label_name[<?=$key;?>]" readonly > 
                            </td>
                            <td>
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_disp_name) ? $row->label_disp_name : (!empty($row->label_name) ? $row->label_name : ''));?>" name="label_disp_name[<?=$key;?>]"> 
                            </td>
                            <td>
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->label_order) ? $row->label_order : '');?>" name="label_order[<?=$key;?>]" >
                            </td>
                        </tr>
                        <?php } } ?>
                    </tbody>
                </table>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / Graph Label
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addMomLabel');?>" >
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <table id="sample_2" class="table-bordered display">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Default Label</th>
                            <th>Graph Label</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(!empty($graphLabels)){
                            foreach ($graphLabels as $key => $row) {
                        ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="hidden" name="id[<?=$key;?>]" value="<?=(!empty($row->id) ? $row->id : '');?>" >
                                <input type="hidden" name="edit_id[<?=$key;?>]" value="<?=(!empty($row->edit_id) ? $row->edit_id : '');?>" >
                                <input type="hidden" name="label_type[<?=$key;?>]" value="<?=(!empty($row->label_type) ? $row->label_type : '');?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[<?=$key;?>]" <?=(!empty($row->edit_status) && $row->edit_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_name) ? $row->label_name : '');?>" name="label_name[<?=$key;?>]" readonly > 
                            </td>
                            <td>
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_disp_name) ? $row->label_disp_name : (!empty($row->label_name) ? $row->label_name : ''));?>" name="label_disp_name[<?=$key;?>]"> 
                            </td>
                            <td>
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->label_order) ? $row->label_order : '');?>" name="label_order[<?=$key;?>]" >
                            </td>
                        </tr>
                        <?php } } ?>
                    </tbody>
                </table>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
</div> 

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
</script>
<script type="text/javascript">
    $('.DynamicSelect').select2({
        placeholder:"Select tags"
    });
</script>
