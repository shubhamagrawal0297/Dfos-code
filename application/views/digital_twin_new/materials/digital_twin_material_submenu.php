<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<style type="text/css">
    .dt-material-nav {
        margin-top: 20px;
        max-width: 100%;
        min-width: 0;
        overflow: visible;
    }
    .dt-material-nav .btn-twin-header {
        display: grid !important;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 8px;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: visible;
    }
    .dt-material-nav .btn-div {
        width: 100% !important;
        min-width: 0;
        margin: 0 !important;
    }
    .dt-material-nav .btn-twins {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        min-height: 40px;
        height: auto !important;
        padding: 8px 12px !important;
        white-space: normal;
        line-height: 1.3;
        text-align: center;
    }
    @media (max-width: 767px) {
        .dt-material-nav {
            padding: 12px !important;
        }
        .dt-material-nav .btn-twin-header {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 360px) {
        .dt-material-nav .btn-twin-header {
            grid-template-columns: 1fr;
        }
    }
</style>
<div class="row dt-material-nav mb-0 p-4 bg-white ml-0 mr-0">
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