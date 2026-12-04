
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; 
// @maulik @30082024 ##userpersona
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];

$isAddIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'setup_infra',
    "access_level_slug"=>'setup_infra_add'
));
$isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'setup_infra',
    "access_level_slug"=>'setup_infra_edit'
));
$isDeleteIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'setup_infra',
    "access_level_slug"=>'setup_infra_delete'
));

//@kiran@17062026 -Improvement - Only Company admin can delete setup infra
$isDeleteIconAvailable = 0;
if($user_role == 2){
    $isDeleteIconAvailable = 1;
}
//end @kiran@17062026

//end @maulik

?>

<?php $this->load->view("layout/header");?>
<style type="text/css">
    .infra-name-error {
        color: #f4516c;
        font-size: 12px;
        margin: 6px 0 0;
        display: none;
    }
    .comp_txt{
        /*background-color: #6200F3;*/
        /*color: #fff;*/
        padding: 4px;
        border-radius: 5px;
        font-size: 18px;
        font-weight: bold;
        padding: 5px;
        display: -webkit-inline-box;
        scale: 1.3;
        /* margin-right: 10px; */
        vertical-align: middle;
    }
    .plant_txt{
        /*background-color: #6F6F71;*/
        /*color: #fff;*/
        padding: 4px;
        border-radius: 5px;
        font-size: 18px;
        padding: 5px;
        display: -webkit-inline-box;
        scale: 1.3;
        margin-right: 10px;
        vertical-align: middle;
    }
    .area_txt{
        /*background-color: #ABABAB;*/
        /*color: #fff;*/
        padding: 4px;
        border-radius: 5px;
        font-size: 18px;
        padding: 5px;
        display: -webkit-inline-box;
        scale: 1.3;
        margin-right: 10px;
        vertical-align: middle;
    }
    .line_txt{
        /*background-color: #ABABAB;*/
        /*color: #fff;*/
        padding: 4px;
        border-radius: 5px;
        font-size: 18px;
        padding: 5px;
        display: -webkit-inline-box;
        scale: 1.3;
        margin-right: 10px;
        vertical-align: middle;
    }
    .fa-plus-circle{
        color: #000;
        font-size: 18px;
        cursor:pointer;
        margin-right: 4px;
        scale: 1.3;
    }
    .jstree-default .jstree-anchor{
        margin: 8px !important;
    }
    .action-switch{
        float: right;
        margin-top: 15px;
    }
    .action-switch > span{
        margin-top: 15px;
    }
    .m-portlet__head-title{
        float: left;
    }
    .mode_txt{
        font-size:16px;
        font-weight: bold; 
    }
    .action_class > i{
        /*display: none;*/
        color: #000;
        font-size: 18px;
        cursor: pointer;
        margin-left: 5px;
    }
    .action_class{
        display: block;
    }
    .action_class:hover{
        text-decoration: none;
        color: #000;
    }
    .tree-col{
        width: 50% !important;
    }
    /* #com_border{
        overflow-x: scroll;
        display: -webkit-box !important;
        flex-wrap: unset !important;
    } */
    ul{
        list-style-type: none !important;
    }

    .modal-lg {
        max-width: 500px;
    }
    .m-content > .m-portlet > .m-portlet__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        height: auto;
        min-height: 5.1rem;
    }
    .m-content > .m-portlet > .m-portlet__head .m-portlet__head-caption {
        display: flex;
        align-items: center;
        flex: 1 1 auto;
        min-width: 0;
    }
    .m-content > .m-portlet > .m-portlet__head .m-portlet__head-title {
        float: none;
        display: block;
        height: auto;
    }
    .m-content > .m-portlet > .m-portlet__head .m-portlet__head-text {
        width: auto;
    }
    .add-site-icon:hover{
        cursor: pointer;
    }
    button.add-site-icon {
        position: static;
        right: auto;
        margin: 0;
        flex: 0 0 auto;
        z-index: 1;
        height: 38px;
        padding: 0 16px;
        width: auto;
        min-width: 125px;
        border-radius: 4px;
        color: #fff;
        font-size: 14px;
        font-weight: 400;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    button.add-site-icon img {
        width: 14px;
        height: 14px;
        margin-right: 8px;
    }
    .m-accordion__item h5 { margin: 10px; }
    .downArrow {display: none;}
    .upArrow {display: inline-block;}
    .collapsed .upArrow {display: none;}
    .collapsed .downArrow {display: inline-block;}
    .toggleImg { float: right; margin-top: 7px;}
    .toggleImg img { width: 26px; height: 26px; margin-right: 3px !important; }
    .dropdown img { width: 20px; height: 20px; margin-top: 6px}
    /* An open action menu must not widen the page or add a horizontal scrollbar. */
    html, body {
        overflow-x: hidden;
    }
    body > .dropdown-menu.infra-row-menu {
        position: fixed !important;
        right: auto !important;
        bottom: auto !important;
        float: none !important;
        transform: none !important;
        width: max-content;
        max-width: calc(100vw - 16px);
        z-index: 1070;
    }
    @media (max-width: 991px) {
        .m-content > .m-portlet > .m-portlet__head {
            flex-wrap: wrap;
            padding-top: 12px;
            padding-bottom: 12px;
        }
        button.add-site-icon {
            margin-left: auto;
        }
        #com_border .m-accordion__item-head {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 8px;
            padding: 12px;
            box-sizing: border-box;
        }
        #com_border .m-accordion__item-head .m-accordion__item-title {
            display: flex;
            align-items: center;
            flex: 1 1 auto;
            min-width: 0;
            width: auto;
            padding-left: 0;
            gap: 8px;
        }
        #com_border .m-accordion__item-head .m-accordion__item-title > img {
            flex: 0 0 auto;
            width: 36px;
            height: 36px;
        }
        #com_border .infra-row-label {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            white-space: nowrap;
        }
        #com_border .infra-row-text {
            display: inline-block;
            white-space: nowrap;
            vertical-align: middle;
        }
        #com_border .infra-row-label.is-marquee .infra-row-text {
            animation: infra-row-marquee 8s linear infinite;
        }
        @keyframes infra-row-marquee {
            0%, 12% { transform: translateX(0); }
            88%, 100% { transform: translateX(calc(-1 * var(--infra-shift, 0px))); }
        }
        #com_border .toggleImg,
        #com_border .dropdown > a.m-btn {
            width: 26px;
            height: 26px;
            min-width: 26px;
            max-width: 26px;
            flex: 0 0 26px;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        #com_border .toggleImg {
            float: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        #com_border .toggleImg img,
        #com_border .dropdown > a.m-btn img {
            width: 26px !important;
            height: 26px !important;
            margin: 0 !important;
        }
        #com_border .dropdown > a.m-btn img {
            display: block;
        }
        #com_border .dropdown > a.m-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }
        #com_border .comp_txt,
        #com_border .plant_txt,
        #com_border .area_txt,
        #com_border .line_txt {
            display: flex;
            align-items: center;
            flex: 0 0 auto;
            scale: 1;
            margin: 0;
            padding: 0;
        }
        #com_border .dropdown {
            display: flex;
            align-items: center;
        }
        #com_border .dropdown > a img {
            margin-top: 0;
        }
    }
</style>

<input type="hidden" id="old_site_id" name="old_site_id" value="<?= htmlspecialchars((string) (!empty($_GET['site_id']) ? $_GET['site_id'] : ''), ENT_QUOTES, 'UTF-8') ?>" />
<input type="hidden" id="old_plant_id" name="old_plant_id" value="<?= htmlspecialchars((string) (!empty($_GET['plant_id']) ? $_GET['plant_id'] : ''), ENT_QUOTES, 'UTF-8') ?>" />
<input type="hidden" id="old_department_id" name="old_department_id" value="<?= htmlspecialchars((string) (!empty($_GET['department_id']) ? $_GET['department_id'] : ''), ENT_QUOTES, 'UTF-8') ?>" />

<div class="m-content">
    <!-- <div class="row">
        <div class="col-lg-12"> -->
            <!--begin::Portlet-->
            <div class="m-portlet m-portlet--mobile bg-white rounded-5">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                <?=$company_name;?>
                                <!-- <?php if($user_role != 5):?>
                                <img class="add-site-icon" src="<?= site_url() ?>assets/image_used/plus-icon.svg" aria-hidden="true" data-toggle="modal" title="Add Site" height="20" width="20" alt="no img" style="margin-top:-4px;"/>
                                <?php endif;?> -->
                            </h3>
                        </div>
                    </div>
                    <?php if($user_role != 5):?>
                    <button title="Add Site" type="button" class="btn btn-success hidden mt-3 add-site-icon"><img src="<?= site_url(); ?>assets/image_used/plus_white.svg" alt="">Add Site</button>
                    <?php endif;?>
                </div>
                <!-- @maulik@26092024 ##Add ids beside name -->
                <div class="m-portlet__body">
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <div class="row" id="com_border">
                        <div class="col-lg-12">
                            <div class="m-portlet__body">
                            <?php if ($site_list) : ?>
                                <!-- @shiv.shankar - 23/11/26 - Reversing the array elements to display the latest site at the top -->
                                 <?php $site_list = array_reverse($site_list); ?>
                                <?php foreach ($site_list as $key => $row) : ?>
                                    <?php $siteDisplayName = trim((string) $row->site_name) === '' ? 'Untitled Site' : $row->site_name; ?>
                                    <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5_<?=$row->site_id;?>" role="tablist">
                                        <div class="m-accordion__item">
                                            <div class="m-accordion__item-head collapsed"
                                                role="tab" id="m_accordion_5_item__s_head_<?=$row->site_id;?>" data-toggle="collapse"
                                                href="#m_accordion_5_item__s_body_<?=$row->site_id;?>" aria-expanded="false">
                                                <span class="m-accordion__item-title" onclick="getPlantData(<?=$row->site_id;?>)"><img src="<?= site_url(); ?>assets/image_used/site_infra.svg" alt="" /><span class="infra-row-label"><span class="infra-row-text">(ID : <?=$row->site_id;?>) &nbsp;<?=$siteDisplayName;?></span></span><span class="toggleImg"><img class="downArrow" src="<?= site_url(); ?>assets/image_used/down_arrow.svg" alt="" /><img class="upArrow" src="<?= site_url(); ?>assets/image_used/up_arrow.svg" alt="" /></span></span>
                                                <span class="comp_txt"> 
                                                    <!-- @maulik @30082024 ##userpersona -->
                                                        <!-- <i class="fa fa-plus-circle" aria-hidden="true" data-toggle="modal" data-target=".site_model_<?=$row->site_id;?>"  title="Add Plant"></i> -->
                                                        <!-- <?php if($isAddIconAvailable) :?>
                                                        <img src="<?= site_url() ?>assets/image_used/plus-icon.svg" class="plantAddPopup" data-site-id="<?=$row->site_id;?>" aria-hidden="true" data-toggle="modal" data-target=".site_model" title="Add Plant" height="17" width="17" alt="no img"  style="margin-top:-7px;"/>
                                                        <?php endif;?>

                                                        <?php if($isEditIconAvailable):?>
                                                        <a href="javascript:void(0)" data-toggle="modal" data-site-id="<?=$row->site_id;?>" title="Edit" class="action_class site_edit_popup">
                                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                        </a>
                                                        <?php endif;?>

                                                        <?php if($isDeleteIconAvailable):?>
                                                        <a href="javascript:void(0)" title="Delete" style="margin-top: -2px;" onclick="functionDelete('site',<?=$row->site_id;?>)" class="action_class">
                                                            <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                        </a>
                                                        <?php endif;?> -->
                                                        
                                                        <?php if($isAddIconAvailable || $isEditIconAvailable || $isDeleteIconAvailable) :?>
                                                        <div class="dropdown">
                                                            <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                                                <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <?php if($isAddIconAvailable) :?>
                                                                <a title="Add Plant" class="dropdown-item plantAddPopup" data-site-id="<?=$row->site_id;?>" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Add Plant"> Add Plant </a>
                                                                <?php endif;?>
                                                                <?php if($isEditIconAvailable):?>
                                                                <a title="Edit" class="dropdown-item site_edit_popup" data-site-id="<?=$row->site_id;?>" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Add Plant"> Edit </a>
                                                                <?php endif;?>
                                                                <?php if($isDeleteIconAvailable):?>
                                                                <a title="Delete" class="dropdown-item" onclick="functionDelete('site',<?=$row->site_id;?>)" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                                                <?php endif;?>
                                                            </div>
                                                        </div>
                                                        <?php endif;?>

                                                    <!-- end -->
                                                </span>
                                                
                                            </div>
                                            <div id="m_accordion_5_item__s_body_<?=$row->site_id;?>" class="collapse" data-parent="#m_accordion_5_<?=$row->site_id;?>">
                                                <div class="m-accordion__item-body">
                                                    <!-- plant lists in body of sites -->
                                                    <div class="m-accordion__item-content"> 
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else :?>
                                <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5_<?=$row->site_id;?>" role="tablist">
                                    <div class="m-accordion__item">
                                        <div class="m-accordion__item-head collapsed"
                                            role="tab" id="m_accordion_5_item__s_head" data-toggle="collapse"
                                            href="#m_accordion_5_item__s_body_<?=$row->site_id;?>" aria-expanded="false">
                                            <span class="m-accordion__item-title">No Records Found</span>  
                                        </div>
                                    </div>
                                </div>
                            <?php endif?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Portlet-->
        <!-- </div>
    </div> -->
</div>

<!-- Add site -->
<div class="modal fade add_site" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Site</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="m-form m-form--fit" id="site_form" method="post" action="<?=site_url();?>admin/site/insert" data-infra-name="1">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="m-portlet__body">
                        <input type="hidden" name="site_id" value="">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="example-email-input" class="form-label">
                                        Site Name <span class="required-star">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="" id="example-email-input" name="site_name" required="" maxlength="100" data-infra-field="1" data-infra-label="Site name">
                                    <p id="site_name_error" class="infra-name-error">Site name cannot contain only spaces.</p>
                                </div>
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
            </div>
        </div>
    </div>
</div>


<!-- plant add model -->
<div id="plant_model" class="modal fade plant_model" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Plant</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="m-form m-form--fit" id="plant_form" method="post" action="<?=site_url();?>admin/plant/insert" data-infra-name="1">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="plant_id" value="">
                    <input type="hidden" name="site_id" value="">
                    <input type="hidden" name="return_url" value="<?=site_url();?>admin/infra/view/new"> <!--//@kiran@13062025-->

                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="example-email-input" class="form-label">
                                        Name <span class="required-star">*</span>
                                    </label>
                                    <input placeholder="Enter Name" class="form-control m-input" type="text" value="" id="example-email-input" name="plant_name" required="" maxlength="100" data-infra-field="1" data-infra-label="Name">
                                    <p class="infra-name-error">Name cannot contain only spaces.</p>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="m-checkbox-inline mt-1">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="is_tracking_allowed" value="1"> Allow User Tracking
                                            <span></span>
                                        </label>
                                    </div>
                                    <!-- <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_tracking_allowed" value="1"> Allow User Tracking -->
                                </div>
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
            </div>
        </div>
    </div>
</div>


<!-- add department -->
<div class="modal fade department_model" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Department</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="m-form m-form--fit" id="dept_form" method="post" action="<?=site_url();?>admin/department/insert" data-infra-name="1">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="site_id" value="">
                    <input type="hidden" name="plant_id" value="">
                    <input type="hidden" name="department_id" value="">
                    <input type="hidden" name="return_url" value="<?=site_url();?>admin/infra/view/new"> <!--//@kiran@13062025-->
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="example-email-input" class="form-label">
                                        Name <span class="required-star">*</span>
                                    </label>
                                    <input placeholder="Enter Name" class="form-control m-input" type="text" value="" id="example-email-input" name="department_name" required="" maxlength="100" data-infra-field="1" data-infra-label="Name">
                                    <p class="infra-name-error">Name cannot contain only spaces.</p>
                                </div>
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
            </div>
        </div>
    </div>
</div>


<!-- add line -->
<div class="modal fade line_model" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Line</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="m-form m-form--fit m-form--label-align-right" id="line_form" method="post" action="<?=site_url();?>admin/line/insert" data-infra-name="1">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="line_id" value="">
                    <input type="hidden" name="site_id" value="">
                    <input type="hidden" name="plant_id" value="">
                    <input type="hidden" name="department_id" value="">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="example-email-input" class="form-label">
                                        Name <span class="required-star">*</span>
                                    </label>
                                    <input placeholder="Enter Name" class="form-control m-input" type="text" value="" id="example-email-input" name="line_name" required="" maxlength="100" data-infra-field="1" data-infra-label="Name">
                                    <p class="infra-name-error">Name cannot contain only spaces.</p>
                                </div>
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
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>

<script type="text/javascript">
    function functionDelete(type = "",id = "",department_id = "",plant_id = "",site_id = "",){
        //@Nilesh@16102026##-Setup Infra delete uses the shared Digital Twin confirm popup
        showDtConfirmSwal('Delete', 'Are you sure want to delete?', 'Yes, Delete').then(function(result) {
            if (!result.isConfirmed) {
                return;
            }
            if(type=="department"){
                window.location.href = site_url+"admin/department/delete/"+id+'?plant_id='+plant_id + '&site_id='+site_id;
            }else if(type == "site"){
                window.location.href = site_url+"admin/site/delete/"+id;
            }else if(type == "plant"){
                window.location.href = site_url+"admin/plant/delete/"+id+'?site_id='+site_id;
            }else if(type == "line"){
                window.location.href = site_url+"admin/line/delete/"+id +'?department_id='+department_id +'&plant_id='+plant_id + '&site_id='+site_id;
            }
        });
    }

    function getPlantData(site_id) {
        user_role = <?= $user_role ?>;
        if ($('#m_accordion_5_item__s_head_' + site_id).hasClass('collapsed')) {
            $.ajax({
                type: 'GET',
                url: site_url + 'admin/settings/infra/SetupInfraNewController/getPlantListNew/' + site_id,
                success: function(data) {
                    try {
                        data = typeof data === 'string' ? JSON.parse(data) : data;

                        if (Array.isArray(data) && data.length > 0) {
                            let plantAccordionHtml = '';

                            data.forEach(function(plant) {
                                // @maulik @30082024 ##userpersona
                                let deptAddIcon = '';
                                let deptEditIcon = '';
                                let deptDeleteIcon = '';
                                if (<?= json_encode($isAddIconAvailable); ?>) {
                                    deptAddIcon = `
                                        <a title="Add Area" class="dropdown-item departmentAddPopup" data-plant-id="${plant.plant_id}" data-site-id="${site_id}" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Add Plant"> Add Area </a>
                                        <!-- <img class="departmentAddPopup" src="<?= site_url() ?>assets/image_used/plus-icon.svg" aria-hidden="true" title="Add Department" height="17" width="17" alt="no img" data-plant-id="${plant.plant_id}" data-site-id="${site_id}"  style="margin-top:-7px;"/> -->
                                    `;
                                }
                                if (<?= json_encode($isEditIconAvailable); ?>) {
                                    deptEditIcon = `
                                        <a title="Edit" class="dropdown-item plant_edit_popup" data-plant-id="${plant.plant_id}" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Add Plant"> Edit </a>
                                        <!-- <a href="javascript:void(0)" data-toggle="modal" class="action_class plant_edit_popup" data-plant-id="${plant.plant_id}" title="Edit" >
                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                        </a> -->
                                    `;
                                }
                                if (<?= json_encode($isDeleteIconAvailable); ?>) {
                                    deptDeleteIcon = `
                                        <a title="Delete" class="dropdown-item" onclick="functionDelete('plant',${plant.plant_id},'','',${site_id});" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                        <!-- <a href="javascript:void(0)" class="action_class" title="Delete" style="margin-top: -2px;" onclick="functionDelete('plant',${plant.plant_id},'','',${site_id});">
                                            <i class="fa fa-trash-o" aria-hidden="true"></i>
                                        </a> -->
                                    `;
                                }
                                let dropdownOption = '';
                                if (<?= json_encode($isAddIconAvailable); ?> || <?= json_encode($isEditIconAvailable); ?> || <?= json_encode($isDeleteIconAvailable); ?>) {
                                    // @maulik @30082024 ##userpersona
                                    dropdownOption += `
                                        <div class="dropdown">
                                            <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                                <img src="<?= site_url(); ?>assets/image_used/white_dots.svg" >
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                            ${deptAddIcon}
                                            ${deptEditIcon}
                                            ${deptDeleteIcon}
                                            </div>
                                        </div>
                                    `;
                                }

                                plantAccordionHtml += `
                                    <div class="m-accordion__item" style="margin:12px;">
                                        <div class="m-accordion__item-head collapsed" role="tab" 
                                            id="m_accordion_plant_head_${plant.plant_id}" data-toggle="collapse" 
                                            href="#m_accordion_plant_body_${plant.plant_id}" aria-expanded="false">
                                            <span class="m-accordion__item-title" onclick="getDepartmentData(${plant.plant_id},${site_id})"><img src="<?= site_url(); ?>assets/image_used/plant_infra.svg" alt="" /><span class="infra-row-label"><span class="infra-row-text">(ID : ${plant.plant_id}) &nbsp; ${plant.plant_name}</span></span><span class="toggleImg"><img class="downArrow" src="<?= site_url(); ?>assets/image_used/down_arrow.svg" alt="" /><img class="upArrow" src="<?= site_url(); ?>assets/image_used/up_arrow.svg" alt="" /></span></span>
                                            <span class="plant_txt">
                                            ${dropdownOption}
                                            `;

                                

                                plantAccordionHtml += `
                                            </span>
                                            
                                        </div>
                                        <div id="m_accordion_plant_body_${plant.plant_id}" class="collapse" 
                                            data-parent="#m_accordion_5_item__s_body_${site_id}">
                                            <div class="m-accordion__item-body">
                                                
                                            </div>
                                        </div>
                                    </div>`;
                            });

                            $('#m_accordion_5_item__s_body_' + site_id).html(plantAccordionHtml);
                        } else {
                            $('#m_accordion_5_item__s_body_' + site_id).html('<h5>No Records Found</h5>');
                        }
                    } catch (error) {
                        console.error('Error parsing JSON response:', error);
                        $('#m_accordion_5_item__s_body_' + site_id).html('<p>Error loading plants. Please try again later.</p>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    $('#m_accordion_5_item__s_body_' + site_id).html('<p>Error loading plants. Please try again later.</p>');
                }
            });
        }
    }

    function getDepartmentData(plant_id,site_id){
        if ($('#m_accordion_plant_head_' + plant_id).hasClass('collapsed')) {
            $.ajax({
                type: 'GET',
                url: site_url + 'admin/settings/infra/SetupInfraNewController/getDepartmentListNew/' + plant_id,
                success: function(data) {
                    try {
                        data = typeof data === 'string' ? JSON.parse(data) : data;

                        if (Array.isArray(data) && data.length > 0) {
                            let deptAccordionHtml = '';
                            
                         

                            data.forEach(function(department) {
                                // @maulik @30082024 ##userpersona
                                let deptEditIcon = '';
                                let deptDeleteIcon = '';
                                let lineAddIcon = '';
                                // Check if isEditIconAvailable is true or 1
                                if (<?= json_encode($isEditIconAvailable); ?>) {
                                    deptEditIcon = `
                                        <a title="Edit" class="dropdown-item department_edit_popup" data-department-id="${department.department_id}" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                        <!-- <a href="javascript:void(0)" class="action_class department_edit_popup" data-department-id="${department.department_id}" data-toggle="modal" title="Edit">
                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                        </a> --> 
                                        `;
                                }

                                if (<?= json_encode($isDeleteIconAvailable); ?>) {
                                    deptDeleteIcon = `
                                        <a title="Delete" class="dropdown-item" onclick="functionDelete('department',${department.department_id},${department.department_id},${department.plant_id},${department.site_id}) " href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                        <!-- <a href="javascript:void(0)" title="Delete" class="action_class" style="margin-top: -2px;" onclick="functionDelete('department',${department.department_id},${department.department_id},${department.plant_id},${department.site_id}) " >
                                            <i class="fa fa-trash-o" aria-hidden="true"></i>
                                        </a> -->
                                    `;
                                }

                                if (<?= json_encode($isAddIconAvailable); ?>) {
                                    lineAddIcon = `
                                        <a title="Add Line" class="dropdown-item lineAddPopup" data-department-id="${department.department_id}" data-plant-id ="${department.plant_id}" data-site-id ="${site_id}"  href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Add Plant"> Add Line </a>
                                        <!-- <img class="lineAddPopup" src="<?= site_url() ?>assets/image_used/plus-icon.svg" aria-hidden="true" data-toggle="modal" title="Add Line" height="17" width="17" alt="no img" data-department-id="${department.department_id}" data-plant-id ="${department.plant_id}" data-site-id ="${site_id}"   style="margin-top:-7px;"/> -->
                                    `;
                                }
                                // end
                                
                                let dropdownOption = '';
                                if (<?= json_encode($isAddIconAvailable); ?> || <?= json_encode($isEditIconAvailable); ?> || <?= json_encode($isDeleteIconAvailable); ?>) {
                                    // @maulik @30082024 ##userpersona
                                    dropdownOption += `
                                        <div class="dropdown">
                                            <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                                <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                            ${lineAddIcon}
                                            ${deptEditIcon}
                                            ${deptDeleteIcon}
                                            </div>
                                        </div>
                                    `;
                                }

                                deptAccordionHtml += `
                                    <div class="m-accordion__item" style="margin:12px;">
                                        <div class="m-accordion__item-head collapsed" role="tab" 
                                            id="m_accordion_dept_head_${department.department_id}" data-toggle="collapse" 
                                            href="#m_accordion_dept_body_${department.department_id}" aria-expanded="false">
                                            <span class="m-accordion__item-title" onclick="getLineData(${department.department_id})"><img src="<?= site_url(); ?>assets/image_used/area_infra.svg" alt="" /><span class="infra-row-label"><span class="infra-row-text">(ID : ${department.department_id}) &nbsp; ${department.department_name}</span></span><span class="toggleImg"><img class="downArrow" src="<?= site_url(); ?>assets/image_used/down_arrow.svg" alt="" /><img class="upArrow" src="<?= site_url(); ?>assets/image_used/up_arrow.svg" alt="" /></span></span>
                                            <span class="area_txt">
                                                ${dropdownOption}
                                            </span>
                                            
                                        </div>
                                        <div id="m_accordion_dept_body_${department.department_id}" class="collapse" 
                                            data-parent="#m_accordion_plant_body_${plant_id}">
                                            <div class="m-accordion__item-body">
                                                
                                            </div>
                                        </div>
                                    </div>`;
                            });

                            $('#m_accordion_plant_body_' + plant_id).html(deptAccordionHtml);
                        } else {
                            $('#m_accordion_plant_body_' + plant_id).html('<h5>No Records Found</h5>');
                        }
                    } catch (error) {
                        console.error('Error parsing JSON response:', error);
                        $('#m_accordion_plant_body_' + plant_id).html('<p>Error loading departments. Please try again later.</p>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    $('#m_accordion_plant_body_' + plant_id).html('<p>Error loading departments. Please try again later.</p>');
                }
            });
        }
    }

    function getLineData(department_id){
        if ($('#m_accordion_dept_head_' + department_id).hasClass('collapsed')) {
            $.ajax({
                type: 'GET',
                url: site_url + 'admin/settings/infra/SetupInfraNewController/getLineListNew/' + department_id,
                success: function(data) {
                    try {
                        data = typeof data === 'string' ? JSON.parse(data) : data;
                        if (Array.isArray(data) && data.length > 0) {
                            let lineAccordionHtml = '';

                            data.forEach(function(line) {

                                let lineEditIcon = '';
                                let lineDeleteIcon = '';
                                // Check if isEditIconAvailable is true or 1
                                if (<?= json_encode($isEditIconAvailable); ?>) {
                                    lineEditIcon = `
                                        <a title="Edit" class="dropdown-item edit_line_popup" data-line-id="${line.line_id}" data-department-id="${department_id}" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                        <!-- <a href="javascript:void(0)" class="action_class edit_line_popup" data-toggle="modal" data-line-id="${line.line_id}" data-department-id="${department_id}" title="Edit" >
                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                        </a> --> 
                                        `;
                                }
                                if (<?= json_encode($isDeleteIconAvailable); ?>) {
                                    lineDeleteIcon = `
                                        <a title="Delete" class="dropdown-item" onclick="functionDelete('line',${line.line_id},${line.department_id},${line.plant_id},${line.site_id})" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                        <!-- <a href="javascript:void(0)" title="Delete" class="action_class" onclick="functionDelete('line',${line.line_id},${line.department_id},${line.plant_id},${line.site_id})" >
                                            <i class="fa fa-trash-o" aria-hidden="true"></i>
                                        </a> -->
                                    `;
                                }

                                let dropdownOption = '';
                                if (<?= json_encode($isAddIconAvailable); ?> || <?= json_encode($isEditIconAvailable); ?> || <?= json_encode($isDeleteIconAvailable); ?>) {
                                    // @maulik @30082024 ##userpersona
                                    dropdownOption += `
                                        <div class="dropdown">
                                            <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                                <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                            ${lineEditIcon}
                                            ${lineDeleteIcon}
                                            </div>
                                        </div>
                                    `;
                                }

                                lineAccordionHtml += `
                                    <div class="m-accordion__item" style="margin:12px;">
                                        <div class="m-accordion__item-head collapsed" role="tab" 
                                            id="m_accordion_line_head_${line.line_id}" data-toggle="collapse" 
                                            href="#m_accordion_line_body_${line.line_id}" aria-expanded="false">
                                            <span class="m-accordion__item-title" onclick="getLocationMapLine(${line.line_id})"><img src="<?= site_url(); ?>assets/image_used/line_infra.svg" alt="" /><span class="infra-row-label"><span class="infra-row-text">(ID : ${line.line_id}) &nbsp; ${line.line_name}</span></span><span class="toggleImg"><img class="downArrow" src="<?= site_url(); ?>assets/image_used/down_arrow.svg" alt="" /><img class="upArrow" src="<?= site_url(); ?>assets/image_used/up_arrow.svg" alt="" /></span></span>
                                            <span class="line_txt">
                                                ${dropdownOption}
                                            </span>
                                            
                                        </div>
                                        <div id="m_accordion_line_body_${line.line_id}" class="collapse" 
                                            data-parent="#m_accordion_dept_body_${department_id}">
                                            <div class="m-accordion__item-body">
                                                
                                            </div>
                                        </div>
                                    </div>`;
                            });

                            $('#m_accordion_dept_body_' + department_id).html(lineAccordionHtml);
                        } else {
                            $('#m_accordion_dept_body_' + department_id).html('<h5>No Records Found</h5>');
                        }
                    } catch (error) {
                        console.error('Error parsing JSON response:', error);
                        $('#m_accordion_dept_body_' + department_id).html('<p>Error loading departments. Please try again later.</p>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    $('#m_accordion_dept_body_' + department_id).html('<p>Error loading departments. Please try again later.</p>');
                }
            });
        }
    }

    function getLocationMapLine(line_id){
        if ($('#m_accordion_line_head_' + line_id).hasClass('collapsed')) {
            $.ajax({
                type: 'GET',
                url: site_url + 'admin/settings/infra/SetupInfraNewController/getLocationMapLine/' + line_id,
                success: function(data) {
                    try {
                        data = typeof data === 'string' ? JSON.parse(data) : data;

                        if (Array.isArray(data) && data.length > 0) {
                            let locationMapAccordionHtml = '';

                            data.forEach(function(locationMap) {
                                locationMapAccordionHtml += `
                                    <div class="m-accordion__item" style="margin:12px;">
                                        <div class="m-accordion__item-head collapsed" role="tab" 
                                            id="m_accordion_resource_head_${locationMap.line_id}" data-toggle="collapse" 
                                            href="#m_accordion_resource_body_${locationMap.line_id}" aria-expanded="false">
                                            <span class="m-accordion__item-title"><img src="<?= site_url(); ?>assets/image_used/machine_infra.svg" alt="" /><span class="infra-row-label"><span class="infra-row-text">(ID : ${locationMap.location_id}) &nbsp;&nbsp; ${locationMap.location_name}</span></span></span>
                                        </div>
                                        <div id="m_accordion_resource_body_${locationMap.line_id}" class="collapse" 
                                            data-parent="#m_accordion_line_body_${line_id}">
                                            <div class="m-accordion__item-body">
                                                
                                            </div>
                                        </div>
                                    </div>`;
                            });

                            $('#m_accordion_line_body_' + line_id).html(locationMapAccordionHtml);
                        } else {
                            $('#m_accordion_line_body_' + line_id).html('<h5>No Records Found</h5>');
                        }
                    } catch (error) {
                        console.error('Error parsing JSON response:', error);
                        $('#m_accordion_line_body_' + line_id).html('<p>Error loading departments. Please try again later.</p>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    $('#m_accordion_line_body_' + line_id).html('<p>Error loading departments. Please try again later.</p>');
                }
            });
        }

    }
</script>
<script type="text/javascript">
    $(document).ready(function() {
        if($('#old_site_id').val())
        {
            getPlantData($('#old_site_id').val());

            var site_id = $('#old_site_id').val();
            setTimeout(function() {
                let accordionHead = $('#m_accordion_5_item__s_head_' + site_id);
                let accordionBody = $('#m_accordion_5_item__s_body_' + site_id);

                if (accordionHead.length && accordionBody.length) {
                    accordionHead.removeClass('collapsed').attr('aria-expanded', 'true');
                    accordionBody.addClass('show');
                }
            }, 500);

            if($('#old_plant_id').val())
            {
                var plant_id = $('#old_plant_id').val();
                setTimeout(function() {
                    let accordionHead = $('#m_accordion_plant_head_' + plant_id);
                    let accordionBody = $('#m_accordion_plant_body_' + plant_id);

                    if (accordionHead.length && accordionBody.length) {
                        accordionHead.removeClass('collapsed').attr('aria-expanded', 'true');
                        accordionBody.addClass('show');
                    }
                    $('#m_accordion_plant_head_' + plant_id).addClass('collapsed');
                    getDepartmentData(plant_id,site_id);
                }, 1000);
            }

            if($('#old_department_id').val())
            {   
                var department_id = $('#old_department_id').val();
                setTimeout(function() {
                    let accordionHead = $('#m_accordion_dept_head_' + department_id);
                    let accordionBody = $('#m_accordion_dept_body_' + department_id);

                    if (accordionHead.length && accordionBody.length) {
                        accordionHead.removeClass('collapsed').attr('aria-expanded', 'true');
                        accordionBody.addClass('show');
                    }
                    $('#m_accordion_dept_head_' + department_id).addClass('collapsed');
                    getLineData(department_id);
                }, 2000);

            }
        }

        $(document).on('click', '.comp_txt img, .comp_txt a, .plant_txt img, .plant_txt a, .area_txt img, .area_txt a, .line_txt img, .line_txt a', function(event) {
            event.stopPropagation(); // Prevent the accordion from toggling
        });

        $(document).on('click', '.comp_txt img, .plant_txt img, .area_txt img, .line_txt img', function() {
            var modalTarget = $(this).data('target'); // Get the target modal from the icon
            if (modalTarget) {
                $(modalTarget).modal('show'); // Show the modal
            }
        });

        $(document).on('click', '.comp_txt a i, .plant_txt a i, .area_txt a i, .line_txt a i', function() {
            var modalTarget = $(this).parent().data('target'); // Get the target modal from the parent anchor tag
            if (modalTarget) {
                $(modalTarget).modal('show'); // Show the modal
            }
        });

        // Manually handle accordion toggling when clicking on the title (optional)
        $(document).on('click', '.m-accordion__item-title', function() {
            var targetAccordion = $(this).closest('.m-accordion__item-head').attr('href');
            $(targetAccordion).collapse('toggle');
        });

        syncInfraRowMarquee();
        watchInfraRowMarquee();
        $(window).on('resize.infraRowMarquee', syncInfraRowMarquee);
        $(document).on('shown.bs.collapse.infraRowMarquee', '#com_border', syncInfraRowMarquee);
    });

    function infraRowText(label) {
        var text = label.querySelector('.infra-row-text');
        if (text) {
            return text;
        }
        text = document.createElement('span');
        text.className = 'infra-row-text';
        while (label.firstChild) {
            text.appendChild(label.firstChild);
        }
        label.appendChild(text);
        return text;
    }

    function clearInfraRowMarquee(label, text) {
        label.classList.remove('is-marquee');
        text.style.removeProperty('--infra-shift');
    }

    function applyInfraRowMarquee(label, narrow) {
        var text = infraRowText(label);
        var shift;
        var nextShift;
        if (!narrow || label.clientWidth <= 0) {
            clearInfraRowMarquee(label, text);
            return;
        }
        shift = text.scrollWidth - label.clientWidth;
        if (shift <= 1) {
            clearInfraRowMarquee(label, text);
            return;
        }
        nextShift = shift + 'px';
        if (label.classList.contains('is-marquee') && text.style.getPropertyValue('--infra-shift') === nextShift) {
            return;
        }
        text.style.setProperty('--infra-shift', nextShift);
        label.classList.add('is-marquee');
    }

    function syncInfraRowMarquee() {
        var narrow = window.matchMedia('(max-width: 991px)').matches;
        var labels = document.querySelectorAll('#com_border .infra-row-label');
        var index;
        for (index = 0; index < labels.length; index++) {
            applyInfraRowMarquee(labels[index], narrow);
        }
    }

    function watchInfraRowMarquee() {
        var root = document.getElementById('com_border');
        if (!root || typeof MutationObserver !== 'function') {
            return;
        }
        var observer = new MutationObserver(function () {
            window.requestAnimationFrame(syncInfraRowMarquee);
        });
        observer.observe(root, { childList: true, subtree: true });
    }
</script>

<script type="text/javascript">

    function focusInfraPopupField(modalSelector, fieldSelector) {
        $(document).on('shown.bs.modal', modalSelector, function () {
            var field = this.querySelector(fieldSelector);
            var end;
            if (!field) {
                return;
            }
            field.focus();
            if (typeof field.setSelectionRange !== 'function') {
                return;
            }
            end = field.value.length;
            field.setSelectionRange(end, end);
        });
    }

    focusInfraPopupField('.add_site', 'input[name="site_name"]');
    focusInfraPopupField('#plant_model', 'input[name="plant_name"]');
    focusInfraPopupField('.department_model', 'input[name="department_name"]');
    focusInfraPopupField('.line_model', 'input[name="line_name"]');

// ----------------------------- Site Add/Edit -----------------------------
    function siteNameIsOnlySpaces(value) {
        return typeof value === 'string' && value !== '' && value.trim() === '';
    }

    function showSiteNameSpaceError(show) {
        $('#site_name_error').toggle(show === true);
    }

    $('#site_form').on('submit', function(event) {
        var name = $(this).find('input[name="site_name"]').val();
        if (!siteNameIsOnlySpaces(name)) {
            showSiteNameSpaceError(false);
            return;
        }
        event.preventDefault();
        showSiteNameSpaceError(true);
    });

    $('#site_form').on('input', 'input[name="site_name"]', function() {
        if (!siteNameIsOnlySpaces($(this).val())) {
            showSiteNameSpaceError(false);
        }
    });

    $('.add-site-icon').click(function(){
        $('input[name="site_name"]').val('');
        $('input[name="site_id"]').val('');
        showSiteNameSpaceError(false);
        $('.add_site .modal-title').html('Add Site');
        $(".add_site").modal('toggle');
    });

    $('.site_edit_popup').click(function(){
        var site_id = $(this).data('site-id');
        $.ajax({
            type: 'get',
            url: site_url + 'admin/settings/infra/SetupInfraNewController/getSiteData/' + site_id,
            success: function(response) {
                var siteData = JSON.parse(response); // Parse the JSON response
                console.log(siteData)
                if (siteData && siteData.length > 0) {
                    // Assuming the first result contains the data you need
                    var site = siteData[0];
                    
                    // Set the site name in the input field
                    $('input[name="site_name"]').val(site.site_name);
                    $('input[name="site_id"]').val(site_id);
                    showSiteNameSpaceError(siteNameIsOnlySpaces(site.site_name));
                    $('.add_site .modal-title').html('Edit Site');
                    // Show the modal
                    $(".add_site").modal('toggle');
                }else {
                    alert('No data found.');
                }
            },error: function(xhr, status, error) {
                console.error("Error occurred: " + error);
            }
        });
    });

// ----------------------------- Plant Add/Edit -----------------------------
    $('.plantAddPopup').click(function(){
        var site_id = $(this).data('site-id');
        $('input[name="site_id"]').val(site_id);
        $('input[name="plant_name"]').val('');
        $('input[name="is_tracking_allowed"]').prop('checked', false);
        $('#plant_model .modal-title').html('Add Plant');
        $("#plant_model").modal('toggle');
    });

    $(document).on('click','.plant_edit_popup',function(){
        var plant_id = $(this).data('plant-id');
        $.ajax({
            type: 'get',
            url: site_url + 'admin/settings/infra/SetupInfraNewController/getPlantData/' + plant_id,
            success: function(response) {
                var plantData = JSON.parse(response); // Parse the JSON response
                if (plantData && plantData.length > 0) {
                    // Assuming the first result contains the data you need
                    var plant = plantData[0];
                    
                    // Set the site name in the input field
                    $('input[name="plant_name"]').val(plant.plant_name);
                    $('input[name="plant_id"]').val(plant_id);
                    $('input[name="site_id"]').val(plant.site_id);
                    // Check if tracking is allowed
                    if (plant.is_tracking_allowed == 1) {
                        $('input[name="is_tracking_allowed"]').prop('checked', true);
                    } else {
                        $('input[name="is_tracking_allowed"]').prop('checked', false);
                    }
                    $('#plant_model .modal-title').html('Edit Plant');
                    // Show the modal
                    $("#plant_model").modal('toggle');
                }else {
                    alert('No data found.');
                }
            },error: function(xhr, status, error) {
                console.error("Error occurred: " + error);
            }
        });
    });

    // ----------------------------- Department Add/Edit -----------------------------
    $(document).on('click','.departmentAddPopup',function(){
        var plant_id = $(this).data('plant-id');
        var site_id = $(this).data('site-id');
        $('input[name="plant_id"]').val(plant_id);
        $('input[name="site_id"]').val(site_id);
        $('input[name="department_name"]').val('');
        $('input[name="department_id"]').val('');
        $('.department_model .modal-title').html('Add Department');
        $(".department_model").modal('toggle');
    })

    $(document).on('click','.department_edit_popup',function(){
        var department_id = $(this).data('department-id');
        $.ajax({
            type: 'get',
            url: site_url + 'admin/settings/infra/SetupInfraNewController/getDeptData/' + department_id,
            success: function(response) {
                var deptData = JSON.parse(response); // Parse the JSON response
                if (deptData && deptData.length > 0) {
                    // Assuming the first result contains the data you need
                    var department = deptData[0];
                    
                    // Set the site name in the input field
                    $('input[name="department_name"]').val(department.department_name);
                    $('input[name="plant_id"]').val(department.plant_id);
                    $('input[name="department_id"]').val(department_id);
                
                    $('.department_model .modal-title').html('Edit Department');
                    // Show the modal
                    $(".department_model").modal('toggle');
                }else {
                    alert('No data found.');
                }
            },error: function(xhr, status, error) {
                console.error("Error occurred: " + error);
            }
        });
    });

    // ----------------------------- Line Add/Edit -----------------------------
    $(document).on('click','.lineAddPopup',function(){
        var department_id = $(this).data('department-id');
        var plant_id = $(this).data('plant-id');
        var site_id = $(this).data('site-id');
        $('input[name="department_id"]').val(department_id);
        $('input[name="plant_id"]').val(plant_id);
        $('input[name="site_id"]').val(site_id);
        
        $('input[name="line_name"]').val('');
        $('input[name="line_id"]').val('');
        $('.line_model .modal-title').html('Add Line');
        $(".line_model").modal('toggle');
    });

    $(document).on('click','.edit_line_popup',function(){
        var line_id = $(this).data('line-id');
        $.ajax({
            type: 'get',
            url: site_url + 'admin/settings/infra/SetupInfraNewController/getLineData/' + line_id,
            success: function(response) {
                console.log(response);
                var lineData = JSON.parse(response); // Parse the JSON response
                if (lineData && lineData.length > 0) {
                    // Assuming the first result contains the data you need
                    var line = lineData[0];
                    
                    // Set the site name in the input field
                    $('input[name="line_name"]').val(line.line_name);
                    $('input[name="line_id"]').val(line_id);
                    $('input[name="department_id"]').val(line.department_id);
                    $('input[name="site_id"]').val(line.site_id);
                    $('input[name="plant_id"]').val(line.plant_id);
                    $('.line_model .modal-title').html('Edit Line');
                    // Show the modal
                    $(".line_model").modal('toggle');
                }else {
                    alert('No data found');
                }
            },error: function(xhr, status, error) {
                console.error("Error occurred: " + error);
            }
        });
    });

    function findInfraActionMenu(dropdownEl) {
        var nested = dropdownEl.querySelector('.dropdown-menu');
        var menus;
        var index;
        var parent;

        if (nested) {
            return nested;
        }
        menus = document.body.children;
        for (index = 0; index < menus.length; index++) {
            if (!menus[index].classList || !menus[index].classList.contains('dropdown-menu')) {
                continue;
            }
            parent = $(menus[index]).data('parent');
            if (parent && parent[0] === dropdownEl) {
                return menus[index];
            }
        }
        return null;
    }

    function infraMenuShouldOpenAbove(toggle, menuHeight) {
        var head = toggle.closest('.m-accordion__item-head');
        var margin = 8;
        var headerClearance = 88;
        var spaceAbove;
        var spaceBelow;
        var rect;

        if (!head || head.classList.contains('collapsed')) {
            return false;
        }
        rect = toggle.getBoundingClientRect();
        spaceAbove = rect.top - headerClearance;
        spaceBelow = window.innerHeight - rect.bottom - margin;
        return spaceAbove >= Math.min(menuHeight, spaceBelow);
    }

    function placeInfraActionMenu(toggle, menu) {
        var rect = toggle.getBoundingClientRect();
        var margin = 8;
        var headerClearance = 88;
        var menuWidth;
        var menuHeight;
        var left;
        var top;
        var available;

        menu.style.display = 'block';
        menu.style.setProperty('position', 'fixed', 'important');
        menu.style.setProperty('right', 'auto', 'important');
        menu.style.setProperty('bottom', 'auto', 'important');
        menu.style.setProperty('float', 'none', 'important');
        menu.style.setProperty('transform', 'none', 'important');
        menu.style.setProperty('width', 'max-content', 'important');
        menu.style.margin = '0';
        menu.style.zIndex = '1070';
        menu.style.maxHeight = 'none';
        menu.style.overflowY = 'visible';

        menuWidth = menu.offsetWidth;
        menuHeight = menu.offsetHeight;
        left = rect.right - menuWidth;
        if (left < margin) {
            left = margin;
        }
        if (left + menuWidth > document.documentElement.clientWidth - margin) {
            left = Math.max(margin, document.documentElement.clientWidth - menuWidth - margin);
        }

        top = rect.bottom + 4;
        if (infraMenuShouldOpenAbove(toggle, menuHeight)) {
            top = rect.top - menuHeight - 4;
        }
        if (top < headerClearance) {
            top = headerClearance;
        }
        available = window.innerHeight - top - margin;
        if (available < menuHeight) {
            menu.style.maxHeight = available + 'px';
            menu.style.overflowY = 'auto';
        }
        menu.style.left = left + 'px';
        menu.style.top = top + 'px';
    }

    // The shared placer shifts this menu left, so it cuts across the department row underneath.
    document.addEventListener('click', function (e) {
        var toggle;
        var dropdownEl;
        var menu;
        var $menu;
        var isOpen;

        if (!e.target || typeof e.target.closest !== 'function') {
            return;
        }
        toggle = e.target.closest('#com_border [data-toggle="dropdown"]');
        if (!toggle) {
            return;
        }
        dropdownEl = toggle.closest('.dropdown');
        if (!dropdownEl) {
            return;
        }
        e.preventDefault();
        e.stopPropagation();

        menu = findInfraActionMenu(dropdownEl);
        if (!menu) {
            return;
        }
        if (menu.parentNode !== document.body) {
            $(menu).detach().appendTo(document.body).data('parent', $(dropdownEl));
        }
        menu.classList.add('infra-row-menu');
        $menu = $(menu);
        isOpen = $menu.is(':visible');
        $('.dropdown-menu').not($menu).hide().removeClass('show');
        if (isOpen) {
            $menu.hide().removeClass('show');
            return;
        }
        placeInfraActionMenu(toggle, menu);
    }, true);
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
