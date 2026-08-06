<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<div class="row mb-0 p-4 bg-white ml-0 mr-0" style="margin-top: 20px;">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <div class="btn-div">
            <a href="<?=site_url('admin/location/csv/add')?>" class="btn btn-twins <?=$submenu_active == 'resource_upload' ? 'btn-success' : 'btn-default';?>">
                Bulk Resource Upload
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url('admin/resource/tag/add')?>" class="btn btn-twins <?=$submenu_active == 'tag_upload' ? 'btn-success' : 'btn-default';?> ">
                Bulk Tags Upload
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url('admin/location/csv/map/add')?>" class="btn btn-twins <?=$submenu_active == 'machine_map_upload' ? 'btn-success' : 'btn-default';?> ">
                Bulk Machine Map
            </a>
        </div>
    </div>
</div>