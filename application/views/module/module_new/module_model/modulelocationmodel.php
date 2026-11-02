<form action="<?=site_url();?>admin/module/ModuleController/UpdateResourceOrder" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <?php $moduleResourceList = $this->SitefunctionIot->getModuleResourceList($module_id,"",true); 
    // echo $this->db->last_query();
    if(!empty($moduleResourceList)){ ?>
        <div class="m-portlet__body">
            <table class="table table-bordered resourceTbl mb-0 mt-0" id="sample_21" style="width: 100% !important;">
                <thead>
                    <tr>
                        <th>Resource Name</th>
                        <th>Order</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($moduleResourceList as $mr_key => $mr_value) : ?>
                    <tr>
                        <td>
                            <input type="hidden" name="location_id[<?=$mr_key;?>]" value="<?=$mr_value->location_id;?>" >
                            <input type="hidden" name="machine_map_id[<?=$mr_key;?>]" value="<?=$mr_value->machine_map_id;?>" >
                            <input type="text" class="form-control m-input" name="resource_naem[<?=$mr_key;?>]" value="<?=$mr_value->location_name;?>" readonly="readonly"  >
                        </td>
                        <td>
                            <input type="number" min="0" class="form-control m-input" name="resource_order[<?=$mr_key;?>]" value="<?=$mr_value->machine_order;?>">
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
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
        <?php 
    } ?>
</form>
<style>
    .dataTables_wrapper{ margin-top: 0px !important; }
</style>
<script>
    $('#sample_21').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
</script>