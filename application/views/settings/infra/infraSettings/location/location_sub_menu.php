<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<div class="row mb-0 p-4 bg-white ml-0 mr-0" style="margin-top: 20px;">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <div class="btn-div">
            <a href="<?=site_url('admin/location/additionalinfo/add?location_id=')?><?=$location_id?>" class="btn btn-twins <?=$active_info == 'basic' ? 'btn-success': 'btn-default';?> ">
                Basic Info
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url('admin/vendor/info?location_id=')?><?=$location_id?>" class="btn btn-twins <?=$active_info == 'vendor' ? 'btn-success' : 'btn-default';?>">
                Vendor Info
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url('admin/xkonnect/info?location_id=')?><?=$location_id?>" class="btn btn-twins <?=$active_info == 'xkonnect' ? 'btn-success' : 'btn-default';?>">
                X-Konnect Info
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url();?>admin/subresource/list/<?=$location_data->location_id;?>" class="btn btn-twins <?=$active_info == 'resource' ? 'btn-success' : 'btn-default';?>">
                Add Sub Resources
            </a>
        </div>
    </div>
</div>
<!-- <a style="float: right;" href="<?=site_url();?>admin/digital-twin-new/machines" class="btn btn-blueButton "> Back</a> -->