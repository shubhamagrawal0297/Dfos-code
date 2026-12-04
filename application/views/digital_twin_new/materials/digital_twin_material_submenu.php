<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<!-- <div class="row mb-0 p-4 bg-white ml-0 mr-0" style="margin-top: 20px;">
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
</div> -->


<!-- Shiv.shankar - 23/11/26 - Fix the responsiveness for sub header digital twin material -->
 <style>
    .btn-twin-header {
        display: block;
        width: 100%;
    }

    .btn-twin-header .btn-div {
        width: 100%;
        margin-right: 0;
    }

    .btn-twin-header .btn-twins {
        display: block;
        width: 100%;
        text-align: center;
        white-space: nowrap;
    }
 </style>
<div class="row btn-twin-header mb-0 p-3 p-md-4 bg-white ml-0 mr-0" style="margin-top: 20px;">
    <div class="col-12 col-md-6 col-lg-3 px-1 mb-2 mb-lg-0 btn-div">
        <a href="<?=site_url();?>admin/digital-twin-new/materials" class="btn btn-twins w-100 <?=$active_material == 'material' ? 'btn-success' : 'btn-default';?>">
            Material Management
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3 px-1 mb-2 mb-lg-0 btn-div">
        <a href="<?=site_url()?>admin/material/type" class="btn btn-twins w-100 <?=$active_material == 'sku' ? 'btn-success' : 'btn-default';?>">
            Add SKU
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3 px-1 mb-2 mb-md-0 btn-div">
        <a href="<?=site_url()?>admin/material/subsku" class="btn btn-twins w-100 <?=$active_material == 'sub sku' ? 'btn-success' : 'btn-default';?>">
            Add SUB SKU
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3 px-1 mb-0 btn-div">
        <a href="<?=site_url()?>admin/material/type/tag" class="btn btn-twins w-100 <?=$active_material == 'material tag' ? 'btn-success' : 'btn-default';?>">
            Add Material Tag
        </a>
    </div>
</div>