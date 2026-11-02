<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<div class="row mb-0 p-4 bg-white ml-0 mr-0" style="margin-top: 20px;">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <div class="btn-div">
            <a href="<?=site_url();?>admin/digital-twin-new/materials" class="btn btn-twins <?=$active_material == 'material' ? 'btn-success': 'btn-default';?> ">
                Material Mangement
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url()?>admin/material/type" class="btn btn-twins <?=$active_material == 'sku' ? 'btn-success' : 'btn-default';?>">
                Add SKU
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url()?>admin/material/subsku" class="btn  btn-twins <?=$active_material == 'sub sku' ? 'btn-success': 'btn-default';?>">
                Add SUB SKU
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url()?>admin/material/type/tag" class="btn  btn-twins <?=$active_material == 'material tag' ? 'btn-success': 'btn-default';?>">
                Add Material Tag
            </a>
        </div>
    </div>
</div>