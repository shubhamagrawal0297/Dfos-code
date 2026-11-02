<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .comp_txt{
        /*background-color: #6200F3;*/
        /*color: #fff;*/
        padding: 4px;
        border-radius: 5px;
        font-size: 18px;
        font-weight: bold;
        padding: 5px;
        display: -webkit-inline-box;
    }
    .plant_txt{
        /*background-color: #6F6F71;*/
        /*color: #fff;*/
        padding: 4px;
        border-radius: 5px;
        font-size: 18px;
        padding: 5px;
        display: -webkit-inline-box;
    }
    .area_txt{
        /*background-color: #ABABAB;*/
        /*color: #fff;*/
        padding: 4px;
        border-radius: 5px;
        font-size: 18px;
        padding: 5px;
        display: -webkit-inline-box;
    }
    .line_txt{
        /*background-color: #ABABAB;*/
        /*color: #fff;*/
        padding: 4px;
        border-radius: 5px;
        font-size: 18px;
        padding: 5px;
        display: -webkit-inline-box;
    }
    .fa-plus-circle{
        color: #000;
        font-size: 18px;
        cursor:pointer;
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
        display: none;
    }
    .action_class:hover{
        text-decoration: none;
        color: #000;
    }
    .tree-col{
        width: 50% !important;
    }
    #com_border{
        overflow-x: scroll;
        display: -webkit-box !important;
        flex-wrap: unset !important;
    }
    ul{
        list-style-type: none !important;
    }

</style>
<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                <?=$company_name;?>
                                <?php if($user_role != 5):?>
                                <i class="fa fa-plus-circle" aria-hidden="true" data-toggle="modal" data-target=".add_site" title="Add Site" ></i>
                                <?php endif;?>
                            </h3>
                        </div>
                        <div class="action-switch">
                            <span class="" style="">
                            <!-- <span class="m-bootstrap-switch m-bootstrap-switch--pill"> -->
                                <span class="mode_txt">Edit Mode</span>&nbsp;&nbsp;
                                <input data-switch="true" type="checkbox" id="m_switch_1">
                                <!-- <input data-switch="true" type="checkbox" id="check_box_data" data-on-color="success"> -->
                                <!-- <input data-switch="true" type="checkedckbox" checked="checked" id="m_switch_1"> -->
                                <!-- <input data-switch="true" id="check_box_data" type="checkbox" checked="checked" data-on-color="success" data-off-color="warning"> -->
                            </span>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <div class="row" id="com_border">
                        <?php if(!empty($site_list)) : ?>
                            <?php foreach ($site_list as $key => $row) : ?>
                                <div class="tree-col">
                                    <div id="m_tree_<?=$row->site_id;?>" class="tree-demo">
                                        <ul>
                                            <li data-jstree='{ "opened" : true, "icon" : "fa fa-globe m--font-industry m--font-primary " }'>
                                                <span class="comp_txt"><?=$row->site_name;?> 
                                                    <?php if($user_role != 5):?>
                                                    <i class="fa fa-plus-circle" aria-hidden="true" data-toggle="modal" data-target=".site_model_<?=$row->site_id;?>"  data-container="body" data-toggle="m-tooltip" data-placement="right" title="Add Plant" ></i>
                                                    <a href="javascript:void(0)" data-toggle="modal" data-target=".site_edit_model_<?=$row->site_id;?>"  title="Edit" class="action_class">
                                                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="javascript:void(0)" title="Delete" onclick="functionDelete('site',<?=$row->site_id;?>)" class="action_class">
                                                        <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                    </a>
                                                    <?php endif;?>
                                                </span>
                                                <?php $plant_list = $this->PlantModel->getPlantList($row->site_id);
                                                if(!empty($plant_list)) : ?>
                                                <ul>
                                                    <?php foreach ($plant_list as $p_key => $p_row) : ?>
                                                    <li data-jstree='{  "opened" : true, "icon" : "fa fa-link  m--font-dark" }'>
                                                        <span class="plant_txt"><?=$p_row->plant_name;?> 
                                                            <i class="fa fa-plus-circle" aria-hidden="true" data-toggle="modal" data-target=".plnat_model_<?=$p_row->plant_id;?>" title="Add Department" ></i>
                                                            <?php if($user_role != 5):?>
                                                            <a href="javascript:void(0)" data-toggle="modal" data-target=".plant_edit_model_<?=$p_row->plant_id;?>" class="action_class" title="Edit" >
                                                                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                            </a>
                                                            <a href="javascript:void(0)" class="action_class" title="Delete" onclick="functionDelete('plant',<?=$p_row->plant_id;?>);">
                                                                <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                            </a>
                                                            <?php endif;?>
                                                        </span>
                                                        <?php $dep_list = $this->Sitefunction->getIdWiseDataAllData("departments","plant_id",$p_row->plant_id);
                                                            if(!empty($dep_list)) : ?>
                                                        <ul>
                                                            <?php foreach ($dep_list as $d_key => $d_row) : ?>
                                                            <li data-jstree='{ "opened" : true, "icon" : "fa fa-bookmark-o m--font-success" }'>
                                                                <span class="area_txt"><?=$d_row->department_name;?>
                                                                    <i class="fa fa-plus-circle" aria-hidden="true" data-toggle="modal" data-target=".department_model_<?=$d_row->department_id;?>" title="Add Line" ></i>
                                                                    <a href="javascript:void(0)" class="action_class" data-toggle="modal" data-target=".department_edit_model_<?=$d_row->department_id;?>" title="Edit" >
                                                                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                                    </a>
                                                                    <a href="javascript:void(0)" title="Delete" class="action_class" onclick="functionDelete('department',<?=$d_row->department_id;?>)" >
                                                                        <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                                    </a>
                                                                </span>

                                                                <?php $resouce_location_list = $this->LocationModel->getLocationMapDepartment($d_row->department_id);
                                                                        // print_r($resouce_location_list);
                                                                if(!empty($resouce_location_list)) : ?>

                                                                <ul>
                                                                    <li data-jstree='{ "opened" : false, "icon" : "fa fa-bookmark-o m--font-success" }'>
                                                                        <span class="area_txt">Resource
                                                                        </span>

                                                                        <ul>
                                                                            <?php foreach ($resouce_location_list as $rl_key => $rl_row) : ?>
                                                                            <li data-jstree='{ "icon" : "fa fa-bookmark-o m--font-success" }'>
                                                                                <span class="line_txt"><?=$rl_row->location_name;?>
                                                                                </span>
                                                                            </li>
                                                                            <?php endforeach;?>
                                                                        </ul>   
                                                                    </li>
                                                                </ul>     
                                                                <?php endif;?>

                                                                <?php $line_list = $this->Sitefunction->getIdWiseDataAllData("lines","department_id",$d_row->department_id);
                                                                        // print_r($line_list);
                                                                if(!empty($line_list)) : ?>

                                                                <ul>
                                                                    <li data-jstree='{ "opened" : true, "icon" : "fa fa-bookmark-o m--font-success" }'>
                                                                        <span class="area_txt">Line
                                                                        </span>

                                                                        <ul>
                                                                            <?php foreach ($line_list as $l_key => $l_row) : ?>
                                                                            <li data-jstree='{ "icon" : "fa fa-bookmark-o m--font-success" }'>
                                                                                <span class="line_txt"><?=$l_row->line_name;?>
                                                                                    <a href="javascript:void(0)" class="action_class" data-toggle="modal" data-target=".line_edit_model_<?=$l_row->line_id;?>" title="Edit" >
                                                                                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                                                    </a>
                                                                                    <a href="javascript:void(0)" title="Delete" class="action_class" onclick="functionDelete('line',<?=$l_row->line_id;?>)" >
                                                                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                                                    </a>
                                                                                </span>

                                                                                    <?php $resouce_line_list = $this->LineModel->getLocationMapLine($l_row->line_id);
                                                                                        // print_r($resouce_line_list);
                                                                                if(!empty($resouce_line_list)) : ?>

                                                                                <ul>
                                                                                    <li data-jstree='{ "opened" : true, "icon" : "fa fa-bookmark-o m--font-success" }'>
                                                                                        <span class="area_txt">Resource
                                                                                        </span> 

                                                                                        <ul>
                                                                                            <?php foreach ($resouce_line_list as $rl_key => $rl_row) : ?>
                                                                                            <li data-jstree='{ "icon" : "fa fa-bookmark-o m--font-success" }'>
                                                                                                <span class="line_txt"><?=$rl_row->location_name;?>
                                                                                                </span>
                                                                                            </li>
                                                                                            <?php endforeach;?>
                                                                                        </ul>   
                                                                                    </li>
                                                                                </ul>
                                                                                       
                                                                                <?php endif;?>
                                                                            </li>
                                                                            <?php endforeach;?>
                                                                        </ul>   
                                                                    </li>
                                                                </ul>     
                                                                <?php endif;?>

                                                                
                                                            </li>
                                                            <?php endforeach;?>
                                                        </ul>
                                                        <?php endif;?>
                                                    </li>
                                                    <?php endforeach;?>
                                                </ul>
                                                <?php endif;?>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif;?>
                    </div>
                    
                </div>
            </div>
            <!--end::Portlet-->
        </div>
    </div>
</div>
<?php if(!empty($site_list)) : ?>
<?php foreach ($site_list as $key => $row) : ?>
<div class="modal fade site_edit_model_<?=$row->site_id;?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Site</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="m-form m-form--fit m-form--label-align-right" id="site_form" method="post" action="<?=site_url();?>admin/site/insert">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="modal-body">
                    <div class="m-portlet__body">
                        <input type="hidden" name="site_id" value="<?=$row->site_id;?>">
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Site Name <span class="required-star">*</span>
                            </label>
                            <?php //echo "<pre>"; print_r($row->site_name); ?>
                            <input class="form-control m-input" type="text" id="example-email-input" value="<?=$row->site_name;?>" name="site_name" required="">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="Submit" class="btn btn-success">Submit</button>
                </div>  
            </form>
        </div>
    </div>
</div>
    <!-- site_edit_model_<?=$row->site_id;?> -->
<?php $plant_list = $this->PlantModel->getPlantList($row->site_id);
    if(!empty($plant_list)) : ?>
        <?php foreach ($plant_list as $p_key => $p_row) : ?>
            <!-- .plant_edit_model_<?=$p_row->plant_id;?> -->
            <div class="modal fade plant_edit_model_<?=$p_row->plant_id;?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Plant</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form class="m-form m-form--fit m-form--label-align-right" id="plant_form" method="post" action="<?=site_url();?>admin/plant/insert">

                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                            <div class="modal-body">
                                <input type="hidden" name="plant_id" value="<?=$p_row->plant_id;?>">
                                <input type="hidden" name="site_id" value="<?=$row->site_id;?>">
                                <?php //echo "<pre>"; print_r($p_row); ?>
                                <div class="m-portlet__body">
                                    <div class="form-group m-form__group row">
                                        <label for="example-email-input" class="form-label">
                                            Name <span class="required-star">*</span>
                                        </label>
                                        <input class="form-control m-input" type="text" value="<?=$p_row->plant_name;?>" id="example-email-input" name="plant_name" required="">
                                    </div>
                                    <div class="form-group m-form__group row">
                                        <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_tracking_allowed" value="1" <?=(isset($p_row) && $p_row->is_tracking_allowed == 1) ? "checked": ''; ?> > Allow User Tracking
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="Submit" class="btn btn-success">Submit</button>
                            </div>  
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade plnat_model_<?=$p_row->plant_id;?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Department</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form class="m-form m-form--fit m-form--label-align-right" id="dept_form" method="post" action="<?=site_url();?>admin/department/insert">

                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                            <div class="modal-body">
                                <input type="hidden" name="site_id" value="<?=$row->site_id;?>">
                                <input type="hidden" name="plant_id" value="<?=$p_row->plant_id;?>">
                                <div class="m-portlet__body">
                                     
                                    <div class="form-group m-form__group row">
                                        <label for="example-email-input" class="form-label">
                                            Name <span class="required-star">*</span>
                                        </label>
                                        <input class="form-control m-input" type="text" value="" id="example-email-input" name="department_name" required="">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="Submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- edit department -->
            <?php $dep_list = $this->Sitefunction->getIdWiseDataAllData("departments","plant_id",$p_row->plant_id);
            if(!empty($dep_list)) : ?>
                <?php foreach ($dep_list as $d_key => $d_row) : ?>
                    <div class="modal fade department_edit_model_<?=$d_row->department_id;?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Department</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="m-form m-form--fit m-form--label-align-right" id="dept_form" method="post" action="<?=site_url();?>admin/department/insert">

                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                    
                                    <div class="modal-body">
                                        <?php // echo "<pre>"; print_r($d_row); ?>
                                        <input type="hidden" name="site_id" value="<?=$row->site_id;?>">
                                        <input type="hidden" name="plant_id" value="<?=$p_row->plant_id;?>">
                                        <input type="hidden" name="department_id" value="<?=$d_row->department_id;?>">
                                        <div class="m-portlet__body">
                                            <?php if($user_role == 2){?>
                                            <div class="form-group m-form__group row">
                                                <label class="form-label">Department owner <span class="required-star">*</span></label>
                                                <select class="form-control" name="area_owner[]" id="area_owner_<?=$p_row->plant_id;?>" style="width: 100%;" >
                                                    <option value="">Select Department Owner</option>
                                                    <?php
                                                        foreach ($plantadmins as $p_key => $value) {
                                                    ?>
                                                        <option value="<?=$value->user_id;?>" <?=(!empty($d_row->area_owner) && $d_row->area_owner == $value->user_id ? 'selected' : '');?> > <?=$value->name;?> </option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                            <?php } ?>
                                            <div class="form-group m-form__group row">
                                                <label for="example-email-input" class="form-label">
                                                    Name <span class="required-star">*</span>
                                                </label>
                                                <input class="form-control m-input" type="text" value="<?=$d_row->department_name;?>" id="example-email-input" name="department_name" required="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="Submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade department_model_<?=$d_row->department_id;?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Add Line</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="m-form m-form--fit m-form--label-align-right" id="line_form" method="post" action="<?=site_url();?>admin/line/insert">

                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                    <div class="modal-body">
                                 <!--        <input type="hidden" name="site_id" value="<?=$row->site_id;?>">
                                        <input type="hidden" name="plant_id" value="<?=$p_row->plant_id;?>"> -->
                                        <input type="hidden" name="department_id" value="<?=$d_row->department_id;?>">
                                        <div class="m-portlet__body">
                                             
                                            <div class="form-group m-form__group row">
                                                <label for="example-email-input" class="form-label">
                                                    Name <span class="required-star">*</span>
                                                </label>
                                                <input class="form-control m-input" type="text" value="" id="example-email-input" name="line_name" required="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="Submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php $line_list = $this->Sitefunction->getIdWiseDataAllData("lines","department_id",$d_row->department_id);
                    if(!empty($line_list)) : ?>
                        <?php foreach ($line_list as $l_key => $l_row) : ?>
                            <div class="modal fade line_edit_model_<?=$l_row->line_id;?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Edit Line</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form class="m-form m-form--fit m-form--label-align-right" id="line_form" method="post" action="<?=site_url();?>admin/line/insert">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                    
                                            <div class="modal-body">
                                                <input type="hidden" name="department_id" value="<?=$d_row->department_id;?>">
                                                <input type="hidden" name="line_id" value="<?=$l_row->line_id;?>">
                                                
                                                <div class="m-portlet__body">
                                            
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Name <span class="required-star">*</span>
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="<?=$l_row->line_name;?>" id="example-email-input" name="line_name" required="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                <button type="Submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;?>
                    <?php endif;?>
                <?php endforeach;?>
            <?php endif;?>
        <?php endforeach;?>
    <?php endif;?>
<div class="modal fade site_model_<?=$row->site_id;?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Plant</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="m-form m-form--fit m-form--label-align-right" id="plant_form" method="post" action="<?=site_url();?>admin/plant/insert">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="modal-body">
                    <input type="hidden" name="site_id" value="<?=$row->site_id;?>">
                    
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Name <span class="required-star">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="" id="example-email-input" name="plant_name" required="">
                        </div>
                        <div class="form-group m-form__group row">
                            <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_tracking_allowed" value="1"> Allow User Tracking
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="Submit" class="btn btn-success">Submit</button>
                </div>  
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif;?>
<div class="modal fade add_site" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Site</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="m-form m-form--fit m-form--label-align-right" id="site_form" method="post" action="<?=site_url();?>admin/site/insert">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="modal-body">
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Site Name <span class="required-star">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="" id="example-email-input" name="site_name" required="">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="Submit" class="btn btn-success">Submit</button>
                </div>  
            </form>
        </div>
    </div>
</div>
<!-- add_site -->
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<!-- <script type="text/javascript">
    <?php if(!empty($site_list)) : ?>
    <?php foreach ($site_list as $key => $row) : ?>
        <?php $plant_list = $this->PlantModel->getPlantList($row->site_id);
        if(!empty($plant_list)) : ?>
        <?php foreach ($plant_list as $p_key => $p_row) : ?>
            var select_ids = "#area_owner_"+"<?=$p_row->plant_id;?>";
            $(select_ids).select2({
                placeholder:"Select Owner"
            });
        <?php endforeach; ?>
        <?php endif;?>
    <?php endforeach; ?>
    <?php endif;?>
</script> -->
<script type="text/javascript">
    var Treeview = function () {
        return {
        //main function to initiate the module
            init: function () {
                <?php if(!empty($site_list)) : ?>
                    <?php foreach ($site_list as $key => $row) : ?>
                        var id_tree = "#m_tree_"+"<?=$row->site_id;?>"; 
                        $(id_tree).jstree({
                            "core" : {
                                "themes" : {
                                    "responsive": false
                                }            
                            },
                            "types" : {
                                "default" : {
                                    "icon" : "fa fa-folder"
                                },
                                "file" : {
                                    "icon" : "fa fa-file"
                                }
                            },
                            "plugins": ["types"]
                        });
                    <?php endforeach; ?>
                <?php endif;?>
            }
        };
    }();
    jQuery(document).ready(function() {    
        Treeview.init();
        // $(".action_class").hide();
    });
</script>
<script type="text/javascript">
    // fa-plus-circle
    // <i class="fa fa-pencil-square" aria-hidden="true"></i>
    $('#m_switch_1').on('switchChange.bootstrapSwitch', function (event, state) {
        if($("#m_switch_1").is(':checked')) {
            $(".fa-plus-circle").hide();
            $(".action_class").show();
            // $('.action_class').css('display','block');
        } else {
            $(".fa-plus-circle").show();
            $(".action_class").hide();
            // $('.action_class').css('display','none');
        }
    });
    function functionDelete(type = "",id = ""){
        //@Nilesh@16102026##-Setup Infra delete uses the shared Digital Twin confirm popup
        showDtConfirmSwal('Delete', 'Are you sure want to delete?', 'Yes, Delete').then(function(result) {
            if (!result.isConfirmed) {
                return;
            }
            if(type=="department"){
                window.location.href = site_url+"admin/department/delete/"+id;
            }else if(type == "site"){
                window.location.href = site_url+"admin/site/delete/"+id;
            }else if(type == "plant"){
                window.location.href = site_url+"admin/plant/delete/"+id;
            }else if(type == "line"){
                window.location.href = site_url+"admin/line/delete/"+id;
            }
        });
    }
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
