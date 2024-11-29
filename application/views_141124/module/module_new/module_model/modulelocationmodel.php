<form action="<?=site_url();?>admin/module/ModuleController/UpdateResourceOrder" method="post">
    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <?php $moduleResourceList = $this->SitefunctionIot->getModuleResourceList($module_id,"",true); 
    // echo $this->db->last_query();
    if(!empty($moduleResourceList)){ ?>
    <div class="row mt-2">
        <div class="col-md-7"><strong>Resource Name</strong></div>
        <div class="col-md-3"><strong>Order</strong></div>
        <div class="col-md-2"><strong>Planning</strong></div>
    </div>
    <hr class="mt-2 mb-2">
    <?php 
    foreach ($moduleResourceList as $mr_key => $mr_value) { ?>
    <div class="row mt-2">
        <div class="col-md-7">
            <input type="hidden" name="location_id[<?=$mr_key;?>]" value="<?=$mr_value->location_id;?>" >
            <input type="hidden" name="machine_map_id[<?=$mr_key;?>]" value="<?=$mr_value->machine_map_id;?>" >
            <input type="text" class="form-control m-input" name="resource_naem[<?=$mr_key;?>]" value="<?=$mr_value->location_name;?>" readonly="readonly"  >
        </div>
        <div class="col-md-3">
            <input type="number" min="0" class="form-control m-input" name="resource_order[<?=$mr_key;?>]" value="<?=$mr_value->machine_order;?>">
        </div>
        <div class="col-md-2 text-center">
            <div class="form-check form-check-inline text-center">
                <input class="form-check-input text-center" type="checkbox" name="planning_status[<?=$mr_key;?>]" id="inlineCheckbox1" value="1" <?=($mr_value->planning_status == 1 ? "checked" : "");?> >
                <!-- <label class="form-check-label" for="inlineCheckbox1"></label> -->
            </div>
        </div>
    </div>  
     <hr class="mt-2 mb-2">
    <?php } } ?>
    <div class="row mt-2">
        <div class="col-12" style="text-align:right;" >
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="Submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>