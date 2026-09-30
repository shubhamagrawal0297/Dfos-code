<?php

$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$fvf_main_field_id_is_dir = "";
$dropdown_id = array();
$is_range = 0;
$range_que = array();
$is_secondary = $other_data->is_secondary;
?>
<?php
if ($is_open_url) {
    $this->load->view("layout/header_open_url");
} else {
    $this->load->view("layout/header");
}
?>

<style type="text/css">
    .form_data{
        top:9px!important;
    }
    .main_form_accordian{
        border:2px solid #e7dcdc !important;
    }
    .AuditView {
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
        /* added by @maulik@10062024 */
        /* position: fixed; */
        /* width: 86%; */
        z-index: 10;
        /* top: 80px; */
        /* end */
    }

    .disabledbutton {
        pointer-events: none;
        opacity: 0.4;
    }

    .AuditView>p {
        font-size: 13px;
    }

    .m-select2 {
        width: 100%;
    }

    .infoIcon {
        font-size: 25px;
        float: right;
        cursor: pointer;
    }

    .closeiconimage {
        position: absolute;
        font-size: 20px;
        cursor: pointer;
    }

    .slider {
        width: 100% !important;
    }

    .repeatSecBorder {
        border: 1px solid lightgrey;
    }   

    .slider .tooltip.bs-tooltip-bottom{
        display: none !important;
    }

    .bs-tooltip-bottom {
      display: none !important;
    }
    
</style>
<style type="text/css">
    .question-div {
        width: 100%;
        box-shadow: 1px 1px 4px 0px;
        padding: 12px 20px;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .section-div {
        box-shadow: 1px 0px 2px 1px black;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    .sectionQuestions {
        /*border:1px solid lightgrey;*/
        margin: 10px;
        padding: 5px;
        border-radius: 5px;
        padding-top: 15px;
    }

    .section-name {
        /*background: lightgrey;*/
        color: #FFFFFF;
        background: rgb(56 97 176);
        margin-bottom: 10px;
        padding: 5px;
        padding-top: 8px;
    }

    .RadioDiv {
        width: 100%;
    }

    .RadioDiv>div>label {
        float: left;
        font-size: 15px;
    }

    .RadioDiv>div>input {
        height: 20px;
        width: 20px;
        margin-left: 4px;
    }

    .icon-flag {
        background: lightgrey;
        padding: 0 10px;
        border: 1px solid lightgrey;
        font-size: 14px;
        border-radius: 5px;
        cursor: pointer;
        margin-left: 5px;
        line-height: 30px;
        padding-top: 5px;
    }

    .question-flags-icons {
        margin-top: 10px;
        margin-left: 10px;
        display: inline-flex;
        width: 100%;
    }

    .active-icon {
        background: #f00a1d;
        border: 1px solid #f00a1d;
        color: #fff;
    }

    .range_sliderdiv {
        min-height: 20px;
        padding: 19px;
        margin-bottom: 20px;
        background-color: #f5f5f5;
        border: 1px solid #e3e3e3;
        border-radius: 4px;
        -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05);
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05);
    }

    .slider.slider-horizontal {
        width: 100%;
    }

    .tooltip {
        opacity: 1;
    }

    .m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 250px;
        border: 2px solid #CCCCCC;
    }

    .material-qtylabel {
        font-weight: bold;
        margin-bottom: -5px;
        font-size: 14px;
    }

    .DynamicSelect {
        width: 100%;
    }

    .img-delete-icon {
        border: 1px solid grey;
        vertical-align: top;
        padding: 4px;
        cursor: pointer;
    }

    .question-info-critical>li {
        color: red;
    }

    .repeatCount {
        background: red;
        padding: 5px 10px;
        border-radius: 50%;
        color: white;
    }

    .repeatCountBtn {
        background: red;
        padding: 5px 10px;
        border-radius: 50%;
        color: white;
        margin-left: 10px;
    }
</style>
<style type="text/css">
    .icon-flag-new {
        background: lightgrey;
        padding: 0 10px;
        border: 1px solid lightgrey;
        font-size: 14px;
        border-radius: 5px;
        cursor: pointer;
        margin-left: 5px;
        line-height: 30px;
        padding-top: 5px;

    }
    /* @maulik@07062024 ui issue */
    .select2-dropdown {
        z-index: 100000;
    }
    /* @maulik@10062024 - fixed audit title header */
    .form_data{
        top:50px;
        position:relative;
    }
</style>
<div class="m-content">
    <!-- Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="confirmationModalLabel">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <h4>Are you sure you want to exit?</h4>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        No
                    </button>
                    <button type="button" class="btn btn-success" id="confirmExit">Yes</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
    
        <?php
        if(true)
        {
        ?>
        <div class="col-md-12">
            <?php
            $currentUrl = current_url();
            $newUiUrl =  str_replace('audit','formfields',$currentUrl);
            $finalUrl = $newUiUrl."?".http_build_query($_GET);
            ?>
            <a class="btn btn-primary float-right mb-3" href="<?=$finalUrl?>" target="_blank">Switch to New UI</a>
        </div>
        <?php
        }
        ?>
        <div class="col-md-12">
            <!-- <button class="btn btn-secondary mb-2" onclick="history.go(-1)">Back</button> -->
            <div class="AuditView" style="border-radius: 0;text-align: center;">
                <!-- @maulik@17072024 - Back button not required in the Open URL form -->
                <?php if(!$is_open_url) {?>
				    <button onclick="$('#confirmationModal').modal('show')" style="float: left;margin-top: -7px;" class="btn btn-secondary mb-2 ml-0">BACK</button>
                <?php } ?>
                <!-- end@maulik -->
                <strong style="text-align: center;font-size: 15px;word-wrap: break-word;"><?= $other_data->fvf_main_form_name; ?></strong>
                <!-- @Maulik @27-05-2024 secondary dynamic report button -->
                    <?php if (!empty($audit_form_dynamic_buttons)) : ?>
                        <?php foreach ($audit_form_dynamic_buttons as $audit_dynamic_button) : ?>
                            <!-- #M0307@maulik@03072024 - API button -->
                            <?php
                                //@kiran@05072024#botforbutton - BOT button 
                                if($audit_dynamic_button->button_url_type == 2) : 
                            ?>
                                <a href='javascript:void(0)' data-id="<?= $audit_dynamic_button->modules_url_id ?>" class="btn btn-dark float-right btn-dynamic ml-3 mr-3 botApibutton"> <?= $audit_dynamic_button->title ?></a>
                            <?php elseif($audit_dynamic_button->disp_new_tab == 2) : ?>
                                <a href='javascript:void(0)' style="margin-top: -5px;" data-url="<?= $audit_dynamic_button->url ?>" class="btn btn-dark float-right btn-dynamic mb-2 mr-3 api-button"> <?= $audit_dynamic_button->title ?> </a>
                            <?php else : ?>
                                <a href='<?= $audit_dynamic_button->url ?>' style="margin-top: -5px;" class="btn btn-dark float-right mb-2 mr-3" <?= $audit_dynamic_button->disp_new_tab == 1 ? 'target="_blank"' : '' ?>> <?= $audit_dynamic_button->title ?> </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>                
                <!-- End -->
            </div>

            <?php 
            if(false) //@mitesh@02072024 -- count_questions_total and count_questions_audited key not exist in new api
            {
                $domain_name = parse_url(base_url(), PHP_URL_HOST);
                // if ($domain_name != 'dfos.azurewebsites.net') { 
                if ($domain_name != HERO_URL) { 
                ?>
                    <div class="mb-3 form_data">
                        <?php
                        $percentage = $other_data->count_questions_audited ? (($other_data->count_questions_audited / $other_data->count_questions_total) * 100) : 0;
                        ?>
                        <div class="progress" style="height: 2rem;">
                            <div class="progress-bar m--bg-success progress-bar-striped" role="progressbar" style="width: <?= $percentage > 0 ? $percentage : 10; ?>%;font-size: 14px;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"><?= $other_data->count_questions_audited; ?> Out of
                                <?= $other_data->count_questions_total; ?></div>
                        </div>
                    </div>
                <?php 
                } 
            } 
            ?>
           
            <?php 
            //@gunjan@08072024-Add sens ro approval button in behalf of is_remak_checked column on basis of main ans id


           
            $ncDetailsFirstObject = isset($ncDetails->nc_detail[0]) ? $ncDetails->nc_detail[0] : false;
            if ($ncDetailsFirstObject) {
                $approvalData = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", array("fvf_main_ans_id" => $ncDetailsFirstObject->fvf_main_ans_id))[0] ?? "";
                if ($ncDetailsFirstObject && $ncDetailsFirstObject->task_status == 2 && $approvalData->is_remark_checked == 0) {
                    ?>
                    <form action="<?= site_url('admin/web/formviaform/auditApprove'); ?>" method="post">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <input type="hidden" name="approveAudit[]" id="approveAudit"
                            value="<?php echo $ncDetailsFirstObject->fvf_main_ans_id; ?>">
                        <input type="submit" value="Send for approval" id="approvalButton" class="btn btn-primary text-white">
                    </form>
                    <?php
                }
            }
                ?>
                
            
            <!-- <div class="m-portlet m-portlet--tab">
				<?php $this->load->view("layout/flash_messages"); ?>
	        	<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/web/formviaform/main/audit/insert_excel"  enctype="multipart/form-data">
	                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
	                <div class="m-portlet__body">
	                    <div class="col-12 row">
	                        <div class="form-group m-form__group col-md-4" style="padding-bottom: 0">
	                            <input type="file" name="audit_excel_file" class="form-control" accept=".xlsx, .xls">
	                        </div>
	                        <div class="col-4">
	                            <button type="Submit" class="btn btn-success">
	                                Conduct Audit Through Excel
	                            </button>
	                        </div>
	                    </div>
	                </div>
	            </form>
	        </div> -->


            <?php
           
            $this->load->view("layout/flash_messages"); ?>
            
            <div class="m-portlet m-portlet--tab form_data">
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="fvfAuditForm" action="<?= site_url(); ?>admin/web/formviaform/main/formaudit/store">

                    <input type="hidden" name="is_draft">
                    <input type="hidden" id="csrf_token_id" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="redirect_url" value="<?= $redirect_url; ?>">
                    <input type="hidden" name="redirect" value="<?= $redirect; ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $other_data->fvf_main_form_id; ?>">
                    <input type="hidden" name="fvf_section_id_audit" value="<?= $fvf_section_id_audit; ?>">
                    <input type="hidden" name="fvf_main_audit_id" value="<?= $fvf_main_audit_id; ?>">
                    <input type="hidden" name="fvf_schedule_id" value="<?= $fvf_schedule_id; ?>">
                    <input type="hidden" name="is_open_url" value="<?= $is_open_url; ?>">
                    <input type="hidden" name="encode_url" value="<?= $encode_url; ?>">
                    <input type="hidden" id="is_process_termination_val" name="is_process_termination_val" value="0">
                    <input type="hidden" name="is_secondary_audit" value="<?= $is_secondary; ?>">
                    <input type="hidden" name="linked_mainaudit_id" value="<?= $linked_mainaudit_id; ?>">
                    <input type="hidden" name="previous_url" value="<?= $previous_url; ?>">

                    <!-- Alarm Closure -->
                    <input type="hidden" name="alarm_notification_id" value="<?= $alarm_notification_id; ?>">
                    <input type="hidden" name="alarm_type" value="<?= $alarm_type; ?>">
                    <input type="hidden" name="closure_module_id" value="<?= $closure_module_id; ?>">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <!-- end -->

                    <!--  NC form -->
                    <input type="hidden" name="nc_id" value="<?= $nc_id; ?>">
                    <!--  end  -->

                    <input type="hidden" name="audit_duration" value="<?= time(); ?>">

                    <input type="hidden" name="form_unique_number" value="<?= $form_unique_number; ?>">

                    <div class="m-portlet__body pt-0">
                        <?php 
                        if ($reference_screen_name == 'secondary_form' && $is_detailbtn_form) {
                        ?>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-lg-12 mt-4">
                                    <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">
                                        <!-- @mitesh@21062024-ttm_secondary_form_view - bind common view for main form details -->
                                        <?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details",[
                                            'main_form'=>$main_form->main_form,
                                            'secondary_forms'=>$main_form->secondary_forms,
                                            'dynamic_labels'=>$dynamic_labels
                                        ]); ?>
                                        <!-- /.@mitesh@21062024-ttm_secondary_form_view-bind common view for main form details -->                           
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                        }
                        if($isTTMClosureForm)
                        {
                            ?>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-lg-12 mt-4">
                                        <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_nc_list" role="tablist">
                                            <!-- @mitesh@21062024-task_to_me_common_nc_detail_view -->
                                            <?php  
                                                $this->load->view("form_via_form/webaudit/tasktome/task_to_me_common_nc_detail_view",[
                                                    'nc_detail'=>$ncDetails->nc_detail,
                                                    'dynamicLabel'=>$dynamic_labels,
                                                    'screen'=>'question_list'
                                                ]);
                                            ?>
                                            <!-- /.@mitesh@21062024-task_to_me_common_nc_detail_view -->                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }

                        $infra_answers = $other_data->audit_data;//@mitesh@saveasdraft@09072024
                        ?>

                        <div class="col-md-12">
                            <div class="infraselection row">
                                <?php if ($other_data->is_fvf_main_site) : ?>
                                    <div class="form-group col-md-4 mt-3">
                                        <?php
                                        $siteValue = $infra_answers?$infra_answers->site_id:'';//@mitesh@saveasdraft@09072024
                                        ?>
                                        <label><?= $other_data->infra_label->site; ?></label>
                                        <select class="infra_question form-control DynamicSelect" name="site_id" id="infra_siteid" required>
                                            <option value=""></option>
                                            <?php
                                            $sitecount = count($sitelist);
                                            foreach ($sitelist as $key => $value) { ?>
                                                <option <?=$siteValue==$value->site_id?'selected':''?> value="<?= $value->site_id; ?>" <?= $sitecount == 1 ? "selected" : ""; ?>><?= $value->site_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <?php if ($other_data->is_fvf_main_plant) : ?>
                                    <div class="form-group col-md-4 mt-3">
                                        <?php
                                        $plantValue = $infra_answers?$infra_answers->plant_id:'';//@mitesh@saveasdraft@09072024
                                        ?>
                                        <label><?= $other_data->infra_label->plant; ?></label>
                                        <select class="infra_question form-control DynamicSelect" name="plant_id" id="infra_plantid" required>
                                            <?php if (count($plantlist) != 1) : ?>
                                                <option value=""></option>
                                            <?php endif; ?>

                                            <?php foreach ($plantlist as $key => $value) { ?>
                                                <option <?=$plantValue==$value->plant_id?'selected':''?> value="<?= $value->plant_id; ?>"><?= $value->plant_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <?php if ($other_data->is_fvf_main_area) : ?>
                                    <div class="form-group col-md-4 mt-3">
                                        <?php
                                        $areaValue = $infra_answers?$infra_answers->area_id:'';//@mitesh@saveasdraft@09072024
                                        ?>
                                        <label><?= $other_data->infra_label->area; ?></label>
                                        <select class="infra_question form-control DynamicSelect" name="area_id" id="infra_areaid" required>

                                            <?php if (count($arealist) != 1) : ?>
                                                <option value=""></option>
                                            <?php endif; ?>

                                            <?php foreach ($arealist as $key => $value) { ?>
                                                <option <?=$areaValue==$value->department_id?'selected':''?> value="<?= $value->department_id; ?>"><?= $value->department_name; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <?php if ($other_data->is_fvf_main_line) : ?>
                                    <div class="form-group col-md-4 mt-3">
                                        <?php
                                        $lineValue = $infra_answers?$infra_answers->line_id:'';//@mitesh@saveasdraft@09072024
                                        ?>
                                        <label>Line</label>
                                        <select class="infra_question form-control DynamicSelect" name="line_id" id="infra_lineid" required>

                                            <?php if (count($linelist) != 1) : ?>
                                                <option value=""></option>
                                            <?php endif; ?>

                                            <?php foreach ($linelist as $key => $value) { ?>
                                                <option <?=$lineValue==$value->line_id?'selected':''?> value="<?= $value->line_id; ?>"><?= $value->line_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <?php if ($other_data->is_fvf_main_resource) : ?>
                                    <div class="form-group col-md-4 mt-3">
                                        <?php
                                        $resourceQuestionValue = $infra_answers?$infra_answers->resource_question:'';//@mitesh@saveasdraft@09072024
                                        ?>
                                        <input class="infra_question" type="hidden" name="resource_question" value="<?= $other_data->fvf_main_resource_question; ?>">
                                        <label><?= $other_data->fvf_main_resource_question ? $other_data->fvf_main_resource_question : 'Resource'; ?></label>
                                        <select class="infra_question form-control DynamicSelect" name="resource_id" id="infra_resourceid" required>

                                            <?php if (!$resourcelist || count($resourcelist) != 1) : ?>
                                                <option value="">Select <?= $other_data->infra_label->resource; ?></option>
                                            <?php endif; ?>

                                            <?php foreach ($resourcelist as $key => $value) { ?>
                                                <option <?=$resourceQuestionValue==$value->resource_id?'selected':''?> value="<?= $value->resource_id; ?>" <?= (!empty($location_id) && $location_id == $value->resource_id ? 'selected' : ''); ?>>
                                                    <?= $value->resource_name; ?></option>
                                            <?php } ?>

                                        </select>
                                    </div>
                                <?php endif; ?>
                                <?php if ($other_data->is_fvf_main_subresource) : ?>
                                    <div class="form-group col-md-4 mt-3">
                                        <?php
                                        $subResourceValue = $infra_answers?$infra_answers->subresource_id:'';//@mitesh@saveasdraft@09072024
                                        ?>
                                        <input class="infra_question" type="hidden" name="subresource_question" value="<?= $other_data->fvf_main_subresource_question; ?>">
                                        <label><?= $other_data->fvf_main_subresource_question ? $other_data->fvf_main_subresource_question : 'Sub Resource'; ?></label>
                                        <select class="infra_question form-control DynamicSelect" name="subresource_id" id="infra_subresourceid" required>

                                            <?php if (!$subresourcelist || count($subresourcelist) != 1) : ?>
                                                <option value="">Select <?= $other_data->infra_label->subresource; ?></option>
                                            <?php endif; ?>

                                            <?php foreach ($subresourcelist as $key => $value) { ?>
                                                <option <?=$subResourceValue==$value->subresource_id?'selected':''?> value="<?= $value->subresource_id; ?>"><?= $value->subresource_name; ?>
                                                </option>
                                            <?php } ?>

                                        </select>
                                    </div>
                                <?php endif; ?>
                                <?php if ($other_data->is_fvf_main_proxydate) : ?>
                                    <div class="form-group col-md-4 mt-3">
                                        <input class="infra_question" type="hidden" name="proxydate_question" value="<?= $other_data->fvf_main_proxydate_question; ?>">
                                        <!-- //@mitesh@11072024-To identify if proxy_date is Month selected or date selected -->
                                        <input class="infra_question" type="hidden" name="is_fvf_main_proxydate" value="<?= $other_data->is_fvf_main_proxydate; ?>">
                                        <label><?= $other_data->fvf_main_proxydate_question ? $other_data->fvf_main_proxydate_question : ($other_data->is_fvf_main_proxydate == 1?'Select Month':'Select Date'); ?></label>
                                        <?php
                                        if($other_data->is_fvf_main_proxydate == 1) //@mitesh@11072024-Proxy date selection == 1 => show month selection
                                        {
                                            $proxyDateValue = $infra_answers?date("Y-m",strtotime($infra_answers->proxy_date)):'';//@mitesh@saveasdraft@09072024
                                        
                                        ?>
                                            <input id="monthInput" class="infra_question form-control" name="proxy_date" type="text" onfocus="(this.type='month')" placeholder="Select Month" onblur="if(!this.value)this.type='text'" value="<?=$proxyDateValue;?>" required>
                                        <?php
                                        }
                                        else if($other_data->is_fvf_main_proxydate == 2) //@mitesh@11072024-Proxy date selection == 2 => show date selection
                                        {
                                            $proxyDateValue = $infra_answers?date("Y-m-d",strtotime($infra_answers->proxy_date)):'';//@mitesh@saveasdraft@09072024
                                        
                                            ?>
                                            <input class="infra_question form-control" name="proxy_date" type="date" onfocus="(this.type='date')" placeholder="Select Date" value="<?=$proxyDateValue;?>" required>
                                            <?php
                                        }

                                        if(false) //@mitesh@11072024-old code comment out
                                        {
                                        ?>
                                        <!-- <input type="month" id="monthInput" name="proxy_date" class="form-control" class="" value=""> -->
                                        <!-- <input type="text" id="monthInput" name="proxy_date" placeholder="Select Month" class="form-control valid" value="" onfocus="(this.type='month')" onblur="(this.type='month')" aria-invalid="false"> -->
                                        <!-- <input class="form-control" type="month"id="monthInput" /> -->
                                        <!-- <input id="monthInput" class="form-control" name="proxy_date" type="month" placeholder="Select Month"> -->
                                        <?php
                                        }
                                        ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($other_data->is_fvf_main_sku) : ?>
                                    <div class="form-group col-md-4 mt-3">
                                        <?php
                                        $skuValue = $infra_answers?$infra_answers->sku_id:'';//@mitesh@saveasdraft@09072024
                                        ?>
                                        <input class="infra_question" type="hidden" name="sku_question" value="<?= $other_data->fvf_main_sku_question; ?>">
                                        <label><?= $other_data->fvf_main_sku_question ? $other_data->fvf_main_sku_question : 'SKU'; ?></label>
                                        <select class="infra_question form-control DynamicSelect" id="sku_id" name="sku_id" required>
                                            <option value=""></option>
                                            <?php
                                            $skucount = count($skulist);
                                            foreach ($skulist as $key => $value) { ?>
                                                <option <?=$skuValue==$value->sku_id?'selected':''?> value="<?= $value->sku_id; ?>" <?= $skucount == 1 ? "selected" : ""; ?> jsonobject='<?= json_encode($value); ?>'><?= $value->sku_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                        </div>
                        <div class="totalscorediv col-md-12 mt-2" style="text-align:right;">
                            <strong style="font-size: 17px;<?= $other_data->is_total_score ? '' : 'display: none;' ?>">Total
                                Score : <span id="totalscorevalue"></span></strong>
                        </div>

                        <div style="<?= $other_data->is_min_max_avg ? '' : 'display: none;' ?>" class="minmaxavgdiv col-md-12 mt-2">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <strong>Min : <span id="minValue">0</span></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <strong>Avg : <span id="avgValue">0</span></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <strong>Max : <span id="maxValue">0</span></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <strong style="font-size: 17px;<?= $other_data->is_is_min_max_avg ? '' : 'display: none;' ?>">Total Score : <span id="totalscorevalue"></span></strong> -->
                        </div>

                        <div class="col-md-12" style="margin-top: 1%;">
                            <?php
                            $question_count = 0;
                            $rpn_qtn = array();

                            $uniqueSectionId = '';
                            $uniqueSectionCount = 0;

                            $totalSections = count($sectionlist);

                            // echo "<pre>";
                            // print_r($sectionlist);
                            // echo "</pre>";

                            foreach ($sectionlist as $keyS => $value_sec) {
                                
                                $showRepeatSectionButton = true; //To hide/show repeat section button                                
                                $isDifferentSection = true; //To identify unique section in loop
                             
                                if($uniqueSectionId == $value_sec->fvf_section_id)
                                {
                                    $isDifferentSection = false;
                                    $uniqueSectionCount++;
                                }
                                else
                                {
                                    $uniqueSectionCount = 0;
                                }

                                if(isset($sectionlist[$keyS+1]) && $sectionlist[$keyS+1]->fvf_section_id ==$value_sec->fvf_section_id)
                                {
                                    $showRepeatSectionButton = false;
                                }

                                $uniqueSectionId = $value_sec->fvf_section_id;

                                //@mitesh@06072026#sub_section - Draft filter only for section-wise audit; main section with sub-sections loads child fvf_section_id rows (URL keeps parent id)
                                if($is_draft_audit && $is_section_wise_audit && $fvf_section_id_audit!=$value_sec->fvf_section_id) //if this is draft audit then dont show other section details other than selected one from dtaft screen
                                {
                                    continue;
                                }
                            ?>
                                <div class="section-div">
                                    <div class="section-name">
                                        <label class="form-label">
                                            <strong><i class="fa fa-circle"></i>&nbsp;&nbsp;<?= $value_sec->fvf_section_name; ?></strong>
                                        </label>
                                    </div>
                                    <div class="sectionQuestions row <?= $value_sec->is_repeat_section ? 'repeatSecBorder' : ''; ?>" id="sectionQuestionId<?= $value_sec->fvf_section_id; ?>">

                                    <input type="hidden" name="is_repeat_section[<?= $value_sec->fvf_section_id; ?>]" value="<?=$value_sec->is_repeat_section?>">

                                        <?php
                                        if ($value_sec->is_repeat_section) :
                                            //$repeat_label = !empty($value_sec->is_repeat_label)?$value_sec->is_repeat_label:'Repeat Section';
                                        ?>
                                            <span class="mb-1"><span class="repeatCountNumber<?= $value_sec->fvf_section_id; ?> repeatCount"><?=($uniqueSectionCount+1)?></span></span>
                                        <?php endif; ?>

                                        <button type="button" style="display:none;" class="btn btn-dark" id="#sectionQuestionId0" onclick="deleteSection(this.id, this);">X </button>

                                        <?php
                                        foreach ($value_sec->question_data as $key => $value) {
                                            $question_count++;
                                            $numberid = $key + 1;
                                            if ($value->is_rpn_question) {
                                                $rpn_qtn[] = $value->fvf_main_field_id;
                                            }
                                            // echo '<pre>';print_r($value); echo '</pre>';

                                            $queAnswer = ""; //@mitesh-saveasdraft - Question's answer will store here in case of save as draft
                                            $queAnswerId = ""; //@mitesh-saveasdraft - Question's answer id will store here in case of save as draft
                                            $isValue = "";
                                            $queMultipleAnswer = "";
                                            $answerRemark = "";
                                            $taskResponsibleId = "";
                                            $isNcMarked = false;
                                            $isImprovement = false;
                                            $isNa = false;
                                            $isRNC = false;
                                            $answerAttachment = false;
                                            $answerMultipleImage = false;
                                            $answerMultipleImageValue = false;
                                            $answerAttachmentFile = false;
                                            $answerAttachmentFileUrl = false;
                                            $answerImage = false;
                                            $answerImageUrl = false;
                                            $answer_number_values = false;
                                            $answer_number_values_array = [""]; //add default value as blank - To show one blank value text field in case of new checksheet fillup time
                                            $taskTargetDate = "";

                                            if (isset($value->answer_object) && isset($value->answer_object->answer)) {
                                                
                                                // echo "<pre>";
                                                // print_r($value->answer_object);
                                                // echo "</pre>";

                                                $queAnswer = trim($value->answer_object->answer);
                                                $queAnswerId = trim($value->answer_object->fvf_main_ans_id);
                                                $queMultipleAnswer = explode(",", $queAnswer);
                                                $isValue = $value->answer_object->is_value;
                                                $answerRemark = $value->answer_object->answer_remark;
                                                $taskResponsibleId = $value->answer_object->task_responsibility_id;
                                                $isNcMarked = $value->answer_object->is_nc_marked;
                                                $isImprovement = $value->answer_object->is_improvement;
                                                $isNa = $value->answer_object->is_na;
                                                $isRNC = $value->answer_object->is_rnc;
                                                $answerAttachment = $value->answer_object->answer_attachment_url;
                                                $answerAttachmentFile = $value->answer_object->answer_attachment;
                                                $answerAttachmentFileUrl = $value->answer_object->answer_attachment_fileurl;
                                                $answerMultipleImage = explode(",", $value->answer_object->answer_multiple_image_url);
                                                $answerMultipleImageValue = explode(",", $value->answer_object->answer);
                                                $answerImage = $value->answer_object->answer_image;
                                                $answerImageUrl = explode(",", $value->answer_object->answer_image_url);
                                                $answer_number_values = $value->answer_object->answer_number_value;
                                                $answer_number_values_array = explode(",",$value->answer_object->answer_number_value);
                                                $taskTargetDate = $value->answer_object->task_target_date!='0000-00-00'?$value->answer_object->task_target_date:'';
                                            }

                                        ?>
                                            <input type="hidden" name="fvf_section_name[<?= $value_sec->fvf_section_id; ?>]" value="<?= $value_sec->fvf_section_name; ?>">
                                            <input type="hidden" name="fvf_section_id[<?= $value_sec->fvf_section_id; ?>]" class="fvf_section_id_class" value="<?= $value_sec->fvf_section_id; ?>">
                                            <input type="hidden" name="fvf_main_field_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="fvf_main_field_id_class" value="<?= $value->fvf_main_field_id; ?>">
                                            <input type="hidden" name="fvf_main_field_name[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $value->fvf_main_field_name; ?>">
                                            <input type="hidden" name="fvf_main_field_type[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $value->fvf_main_field_type; ?>">
                                            <input type="hidden" name="fvf_main_field_option_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id='fvf_main_field_option_id<?= $value->fvf_main_field_id; ?>' value=''>
                                            <input type="hidden" name="fvf_main_field_option_jsonobject[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id='fvf_main_field_option_jsonobject<?= $value->fvf_main_field_id; ?>' value=''>
                                            <input type="hidden" name="fvf_main_field_option_value[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id='fvf_main_field_option_value<?= $value->fvf_main_field_id; ?>' value=''>
                                            <?php
                                            if($show_save_as_draft) { //@mitesh@26072027 - if question list open for draft then bind hidden answer id else not (While audit clone time)...
                                            ?>
                                            <input type="hidden" class="hidden_answer_id" name="fvf_main_ans_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id='fvf_main_ans_id<?= $value->fvf_main_field_id; ?>' value='<?=$queAnswerId?>'>
                                            <?php
                                            }
                                            ?>    
                                            <div class="<?= $columnstyle; ?> audit-question-div mt-1" id="is_process_termination<?= $question_count; ?>">
                                                <div class="form-group m-form__group row">
                                                    <div class="question-div">
                                                        <div class="question-name">
                                                            <label class="form-label" style="width: 100%;text-align: left;">
                                                                <strong><?= $numberid; ?>:&nbsp;<?= $value->fvf_main_field_name; ?></strong>
                                                                <?php if ($value->is_info_icon) : ?>
                                                                    <i class="fa fa-info-circle infoIcon" data-rel="<?= $value->is_critical_point_mapping; ?>" rel="<?= $value->fvf_main_field_id; ?>"></i>
                                                                <?php endif; ?>
                                                            </label>

                                                            <?php if ($value->is_info_display_view) : ?>
                                                                <div class="info-div ml-3">
                                                                    <ul class="question-info <?= $value->is_critical_point_mapping ? 'question-info-critical' : ''; ?>">
                                                                        
                                                                        <!--@gunjan@19072024-Display Question Information-->
                                                                        <?php $questionJSON  = $value->is_question_json; // to get checkbox flag and color of question specification
                                                                              $data = json_decode($questionJSON);// get json parameters in php
                                                                              if($questionJSON=='' || $questionJSON=='NULL'){ 
                                                                                $data->info1->flag = '1';
                                                                                $data->info2->flag = '1';
                                                                                $data->info3->flag = '1';
                                                                                $data->info4->flag = '1';
                                                                                $data->info5->flag = '1';
                                                                              }
                                                                              else
                                                                              {} ?>
                                                                        <?php if ($value->fvf_main_field_info && $data->info1->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->info1->color;  ?>"><?= $value->fvf_main_field_info; ?></li>
                                                                        <?php endif; ?>
                                                                        <?php if ($value->fvf_main_field_info2 && $data->info2->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->info2->color;  ?>"><?= $value->fvf_main_field_info2; ?></li>
                                                                        <?php endif; ?>
                                                                        <?php if ($value->fvf_main_field_info3 && $data->info3->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->info3->color;  ?>"><?= $value->fvf_main_field_info3; ?></li>
                                                                        <?php endif; ?>
                                                                        <?php if ($value->fvf_main_field_info4 && $data->info4->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->info4->color;  ?>"><?= $value->fvf_main_field_info4; ?></li>
                                                                        <?php endif; ?>
                                                                        <?php if ($value->fvf_main_field_info5 && $data->info5->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->info5->color;  ?>"><?= $value->fvf_main_field_info5; ?></li>
                                                                        <?php endif; ?>
                                                                        <!--@gunjan@15072024-Display Question Specification-->
                                                                        <!-- <?php $questionJSON  = $value->is_question_json; // to get checkbox flag and color of question specification
                                                                              $data = json_decode($questionJSON); // get json parameters in php?>
                                                                        <?php if ($value->fvf_main_question_specification_first && $data->speci1->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->speci1->color;  ?>"><?= $value->fvf_main_question_specification_first; ?></li>
                                                                        <?php endif; ?>
                                                                        <?php if ($value->fvf_main_question_specification_second && $data->speci2->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->speci2->color;  ?>"><?= $value->fvf_main_question_specification_second; ?></li>
                                                                        <?php endif; ?>
                                                                        <?php if ($value->fvf_main_question_specification_third && $data->speci3->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->speci3->color;  ?>"><?= $value->fvf_main_question_specification_third; ?></li>
                                                                        <?php endif; ?>
                                                                        <?php if ($value->fvf_main_question_specification_fourth && $data->speci4->flag == '1') : ?>
                                                                            <li style="color:<?php echo $data->speci4->color;  ?>"><?= $value->fvf_main_question_specification_fourth; ?></li>
                                                                        <?php endif; ?>
                                                                        <?php if ($value->fvf_main_question_specification_fifth && $data->speci5->flag== '1') : ?>
                                                                            <li style="color:<?php echo $data->speci5->color;  ?>"><?= $value->fvf_main_question_specification_fifth; ?></li>
                                                                        <?php endif; ?> -->
                                                                    </ul>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php 
                                                            if (false && $value->planned_value) : //@mitesh@02072024-false condition added as planned_value not exist in new api ?>
                                                                <label class="col-md-12">Planned Value :
                                                                    <?= $value->planned_value; ?></label>
                                                            <?php 
                                                            endif; 
                                                            ?>
                                                        </div>

                                                        <div class="question-ans-options ml-3">
                                                            <!-- @Maulik convert text based on type_setting value @24-04-2024 -->
                                                            <?php if ($value->fvf_main_field_type == "Textbox") {
                                                                $type_settings = $value->type_settings;
                                                                if ($type_settings == 1) {
                                                                    $convertFunction = ''; // Default 1 as type
                                                                }
                                                                if ($type_settings == 2) {
                                                                    $convertFunction = 'toUpperCase';
                                                                } else if ($type_settings == 3) {
                                                                    $convertFunction = 'toLowerCase';
                                                                } else if ($type_settings == 4) {
                                                                    $convertFunction = 'toTitleCase';
                                                                }

                                                            ?>
                                                                <textarea class="form-control required_input" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" oninput="autoResize(this,<?= $value->fvf_main_field_id ?>); <?= $convertFunction ? "convertText(this, '{$convertFunction}');" : "" ?>" id="Textbox<?= $value->fvf_main_field_id; ?>" type-setting="<?= $value->type_settings ?>" required><?= $queAnswer; ?></textarea>
                                                            <?php } ?>
                                                            <script>
                                                                function convertText(textarea, conversionType) {
                                                                    let text = textarea.value;
                                                                    let convertedText;
                                                                    switch (conversionType) {
                                                                        case 'toLowerCase':
                                                                            convertedText = text.toLowerCase();
                                                                            break;
                                                                        case 'toUpperCase':
                                                                            convertedText = text.toUpperCase();
                                                                            break;
                                                                        case 'toTitleCase':
                                                                            convertedText = text.replace(/\w\S*/g, function(txt) {
                                                                                return txt.charAt(0).toUpperCase() + txt
                                                                                    .substr(1).toLowerCase();
                                                                            });
                                                                            break;
                                                                        default:
                                                                            convertedText = text;
                                                                    }
                                                                    textarea.value = convertedText;
                                                                }
                                                            </script>
                                                            <!-- End -->
                                                            <?php if ($value->fvf_main_field_type == "Bluetooth") { ?>
                                                                <input type="number" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="bluetooth<?= $value->fvf_main_field_id; ?>" value="<?= $queAnswer; ?>" class="required_input form-control" required>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Email") { ?>
                                                                <input type="email" id="emailId<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer; ?>" class="required_input form-control" required>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "QrBarCode") { ?>
                                                                <input type="text" id="QrBarCodeid<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer; ?>" class="required_input form-control" required>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Number") { ?>

                                                                <?php //added by vipin@22Nov2023
                                                                if ($other_data->is_validation_form == 1) {
                                                                    if ($value->is_validation == "1" && !empty($value->esg_answer_formula)) {
                                                                        $validation_fields[] = $value->validation_fields;
                                                                    }
                                                                ?>
                                                                    <input type="number" data-id="numberidv<?= $value->fvf_main_field_id; ?>" clone_id="<?=$keyS?>" id="numberidv<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer ?>" class="required_input form-control" oninput="return checkFormValidation(this,{is_number_range:<?= $value->is_number_range; ?>,number_min_range:<?= $value->number_min_range; ?>,number_max_range:<?= $value->number_max_range; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>})" esg_answer_formula="<?= $value->esg_answer_formula ?>" number_max_range="<?= $value->number_max_range ?>" number_min_range="<?= $value->number_min_range ?>" is_number_range="<?= $value->is_number_range ?>" required>
                                                                <?php }
                                                                //end
                                                                else { ?>

                                                                    <?php if (false && $value->planned_value) { //@mitesh@02072024-false condition added as planned_value not exist in new api ?>

                                                                        <input type="number" data-id="numberidv<?= $value->fvf_main_field_id; ?>" clone_id="<?=$keyS?>" id="numberidv<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer ?>" class="required_input form-control numberidv" oninput="return checkNumberRangedata(this,{is_number_range:<?= $value->is_number_range; ?>,number_min_range:<?= $value->plan_minimim; ?>,number_max_range:<?= $value->plan_maximum; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>, planned_value:<?= $value->planned_value; ?>, displayIngreaterEqual:<?= $value->displayIngreaterEqual; ?>,displayInlesserEqual:<?= $value->displayInlesserEqual; ?>,is_remark_outrange:<?= $value->is_remark_outrange; ?>})" required>

                                                                    <?php } else { ?>

                                                                        <input type="number" data-id="numberidv<?= $value->fvf_main_field_id; ?>" clone_id="<?=$keyS?>" id="numberidv<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer ?>" class="required_input form-control numberidv" oninput="return checkNumberRange(this,{is_number_range:<?= $value->is_number_range; ?>,number_min_range:<?= $value->number_min_range; ?>,number_max_range:<?= $value->number_max_range; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>,is_remark_outrange:<?= $value->is_remark_outrange; ?>,is_answer_remark:<?= $value->is_answer_remark; ?>,is_answer_remark_required:<?= $value->is_answer_remark_required; ?>})" required>
                                                                        <?php
                                                                        
                                                                        if ($queAnswer) {
                                                                        ?>
                                                                            <script>
                                                                                document.addEventListener('DOMContentLoaded', function() {
                                                                                    //alert("Check Number Range called");
                                                                                    var numberRange = document.querySelector('.numberidv[data-id="numberidv<?= $value->fvf_main_field_id; ?>"][clone_id="<?=$keyS?>"]');
                                                                                    checkNumberRange(numberRange,{is_number_range:<?= $value->is_number_range; ?>,number_min_range:<?= $value->number_min_range; ?>,number_max_range:<?= $value->number_max_range; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>,is_remark_outrange:<?= $value->is_remark_outrange; ?>,is_answer_remark:<?= $value->is_answer_remark; ?>,is_answer_remark_required:<?= $value->is_answer_remark_required; ?>})
                                                                                });
                                                                            </script>
                                                                    <?php
                                                                        }
                                                                     }
                                                                } ?>

                                                            <?php } ?>
                                                            <!-- @Maulik @17Apr2024 add filter to date selection based on past_days and future_days value -->
                                                            <?php if ($value->fvf_main_field_type == "Date") {
                                                                $pastDays = $value->past_days;
                                                                $futureDays = $value->future_days;

                                                                // echo 'pastdays '.$pastDays.'<br>';
                                                                // echo 'futuredays '.$futureDays.'<br>';
                                                                // $minDate = "";
                                                                // $maxDate = "";

                                                                $currentDate = date('Y-m-d');
                                                                if ($pastDays == 0 && $futureDays == 0) {
                                                                    $minDate = "";
                                                                    $maxDate = "";
                                                                } else if ($pastDays == 1 && $futureDays == 1) {
                                                                    $minDate = $currentDate;
                                                                    // $maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
                                                                    $maxDate = $currentDate;
                                                                } else if ($pastDays == 0) {
                                                                    $minDate = "";
                                                                    $maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
                                                                } else if ($futureDays == 0) {
                                                                    $minDate = date('Y-m-d', strtotime("-" . min($pastDays, ($pastDays - 1)) . "days"));
                                                                    $maxDate = "";
                                                                } else {
                                                                    $minDate = date('Y-m-d', strtotime("-" . min($pastDays, ($pastDays - 1)) . "days"));
                                                                    $maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
                                                                }


                                                            ?>
                                                                <input type="date" id="dateId<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer ? $queAnswer : $currentDate ?>" class="required_input form-control" required min="<?= $minDate ?>" max="<?= $maxDate ?>" placeholder="">


                                                            <?php } ?>
                                                            <!-- End -->
                                                            <?php if ($value->fvf_main_field_type == "DateTime") { ?>
                                                                <input type="text" id="dateTimeId<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer; ?>" class="required_input form-control m_datetimepicker_datetime" required>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Time") { ?>
                                                                <input type="text" id="timeId<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer; ?>" class="required_input form-control m_datetimepicker_time" required>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "QrCode") { ?>
                                                                <input type="text" id="QRcodeId<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $queAnswer; ?>" class="form-control required_input" required>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Dropdown") {
                                                                $dropdown_id[] = 'dropdownAnswertype' . $value->fvf_main_field_id.'_'.$keyS;
                                                            ?>

                                                                <select data-uniquesectioncount="<?=$uniqueSectionCount?>" clone_id="<?=$keyS?>" data-clone_id="dropdownAnswertype<?= $value->fvf_main_field_id; ?>_<?=$keyS?>" data-questionid="<?= $value->fvf_main_field_id; ?>" class="required_input form-control select2removed dropdownAnswertype type_dropdown" data-uniqueid="dropdownAnswertype<?= $value->fvf_main_field_id; ?>_<?=$keyS?>" data-sectionkey="<?=$keyS?>" id="dropdownAnswertype<?= $value->fvf_main_field_id; ?>_<?=$keyS?>" data-section-id="<?= $value_sec->fvf_section_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" onchange="return drpdownOptionSelected(this,'<?= $value->fvf_main_field_id; ?>','<?= $question_count + 1 ?>',<?= $value->is_answer_remark_required ?>)" maxqnum="<?= $value->fvf_max_question_number; ?>" required>
                                                                    <option value="">--- Select Answer ---</option>
                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                        //for remarks required option type #vipin@10Jan2023
                                                                        if ($value->is_answer_remark_required == 1) {
                                                                            $value_op->is_option_remark_required = 1;
                                                                        }
                                                                        $selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                                                                        $json_value_op = json_encode($value_op, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
                                                                    ?>
                                                                        <option data-fvf-answer-id="<?=$queAnswerId?>" data-is-parent-question="<?=$value_op->is_parent_question?>" data-optionid='<?=$value_op->fvf_main_field_option_id?>' value="<?= $value_op->fvf_main_field_option_name; ?>" class="dropdownId<?= $value->fvf_main_field_id; ?>" idname="<?= $value_op->fvf_main_field_option_id; ?>" rel="<?= $value_op->is_notok_flag; ?>" jsonobject='<?= htmlspecialchars($json_value_op, ENT_QUOTES, 'UTF-8'); ?>' dropdownvalue="<?= $value_op->fvf_main_field_option_value; ?>" <?= $selected ?>>
                                                                            <?= $value_op->fvf_main_field_option_name; ?></option>
                                                                        <?php
                                                                        // If the option is selected, add a script to call the JavaScript function
                                                                        if ($selected) {
                                                                        ?>
                                                                            <script>
                                                                                
                                                                                document.addEventListener('DOMContentLoaded', function() {
                                                                                    //alert("DD selected");
                                                                                    var dropdown = document.querySelector('.dropdownAnswertype[data-uniqueid="dropdownAnswertype<?= $value->fvf_main_field_id; ?>_<?=$keyS?>"]');
                                                                                    drpdownOptionSelected(dropdown, '<?= $value->fvf_main_field_id; ?>', '<?= $question_count + 1 ?>', <?= $value->is_answer_remark_required ?>,'<?=$answerRemark?>','onload');
                                                                                });
                                                                            </script>
                                                                    <?php
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            <?php } ?>

                                                            <!-- @mitesh-12062024 -->
                                                             <?php if ($value->fvf_main_field_type == "DrillDown") {
                                                                $dropdown_id[] = 'dropdownAnswertype' . $value->fvf_main_field_id;
                                                            ?>
                                                                <select clone_id="<?=$keyS?>" data-clone_id="dropdownAnswertype<?= $value->fvf_main_field_id; ?>_<?=$keyS?>" class="required_input form-control select2removed drillDown-select DynamicSelect" data-sectionkey="<?=$keyS?>" data-question-type="drilldown" data-question-id="<?= $value->fvf_main_field_id; ?>" data-drilldown_api="<?= $value->drilldown_api; ?>" data-drilldownanswer="<?=$queAnswer?>" data-drilldownqueid="<?= $value->drilldown_relational_qn_id; ?>" id="dropdownAnswertype<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" onchange="return drillDownOptionSelectedFn(this,'<?= $value->fvf_main_field_id; ?>')" maxqnum="<?= $value->fvf_max_question_number; ?>" required>
                                                                    <option value="">--- Select Answer ---</option>
                                                                </select>
                                                            <?php } ?>
                                                            <!-- @mitesh-12062024 -->

                                                            <?php if ($value->fvf_main_field_type == "Resource") { ?>
                                                                <select class="required_input form-control select2removed" id="resourceAnswertype<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname")' required>
                                                                    <option value="">--- Select Resource ---</option>
                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                    ?>
                                                                        <option value="<?= $value_op->fvf_main_field_option_name; ?>" idname="<?= $value_op->fvf_main_field_option_id; ?>" <?= $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '' ?>>
                                                                            <?= $value_op->fvf_main_field_option_name; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "User") { ?>
                                                                <select class="required_input form-control select2removed" id="userAnswertype<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname")' required>
                                                                    <option value="">--- Select User ---</option>
                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                        $selected =  $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?= $value_op->fvf_main_field_option_name; ?>" idname="<?= $value_op->fvf_main_field_option_id; ?>" <?= $selected ?>>
                                                                            <?= $value_op->fvf_main_field_option_name; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Material") { ?>
                                                                <select class="required_input form-control select2removed" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="materialAnswerTypeMain<?= $value->fvf_main_field_id; ?>" onchange="materialSelected(this,'Main','<?= $value->fvf_main_field_id; ?>')" required>
                                                                    <option value="">--- Select Material ---</option>
                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                        $selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?= $value_op->fvf_main_field_option_name; ?>" data-id="<?= $value_op->fvf_main_field_option_id; ?>" <?= $selected ?>>
                                                                            <?= $value_op->fvf_main_field_option_name; ?></option>
                                                                        <?php
                                                                        if ($selected) {
                                                                        ?>
                                                                            <script>
                                                                                document.addEventListener('DOMContentLoaded', function() {
                                                                                    var dropdown = document.getElementById('materialAnswerTypeMain<?= $value->fvf_main_field_id; ?>');
                                                                                    materialSelected(dropdown, 'Main', '<?= $value->fvf_main_field_id; ?>');
                                                                                });
                                                                            </script>
                                                                    <?php
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <?php if ($value->is_fetchqty_btn) : ?>
                                                                    <div class="materialqtydiv mt-3" id="materialqtyDivMain<?= $value->fvf_main_field_id; ?>" style="display: none;">
                                                                        <button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'Main','<?= $value->fvf_main_field_id; ?>')">Fetch
                                                                            Quantity</button>
                                                                        <p class="material-qtylabel" id="materialQtyLabelMain<?= $value->fvf_main_field_id; ?>">
                                                                        </p>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <?php if ($value->is_value) : ?>
                                                                    <div class="mt-2">
                                                                        <input type="text" name="is_value[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" placeholder="Material Value" value="<?= $isValue; ?>" class="required_input form-control" required>
                                                                    </div>
                                                                <?php endif; ?>

                                                            <?php } ?>

                                                            <?php
                                                            //sku type answer #vipin@22Mar2024 
                                                            if ($value->fvf_main_field_type == "sku") { ?>
                                                                <select class="required_input  form-control select2removed <?= ($value->is_sku == '1') ? 'isSkuValidation' : '' ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="skuAnswerTypeMain<?= $value->fvf_main_field_id; ?>" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","data-id")' required>
                                                                    <option value="">--- Select SKU ---</option>
                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                        $selected =  $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?= $value_op->fvf_main_field_option_name; ?>" data-id="<?= $value_op->fvf_main_field_option_id; ?>" jsonobject='<?= json_encode($value_op); ?>' <?= $selected; ?>>
                                                                            <?= $value_op->fvf_main_field_option_name; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <?php if ($value->is_fetchqty_btn) : ?>
                                                                    <div class="materialqtydiv mt-3" id="materialqtyDivMain<?= $value->fvf_main_field_id; ?>" style="display: none;">
                                                                        <button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'Main','<?= $value->fvf_main_field_id; ?>')">Fetch
                                                                            Quantity</button>
                                                                        <p class="material-qtylabel" id="materialQtyLabelMain<?= $value->fvf_main_field_id; ?>">
                                                                        </p>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <?php if ($value->is_value) : ?>
                                                                    <div class="mt-2">
                                                                        <input type="text" name="is_value[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" placeholder="Material Value" value="" class="form-control" required>
                                                                    </div>
                                                                <?php endif; ?>

                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Api") { ?>
                                                                <select class="required_input form-control select2removed" id="apiAnswertype<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" onchange="return apiDropdownChange(this,'<?= $value->fvf_main_field_id; ?>')" required>
                                                                    <option value="">--- Select Value ---</option>
                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                        $selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                                                                    ?>
                                                                        <option data-optionid='<?=$value_op->fvf_main_field_option_id?>' value="<?= $value_op->fvf_main_field_option_name; ?>" api_parameters_object='<?= json_encode($value_op->api_parameters_object); ?>' <?= $selected; ?>>
                                                                            <?= $value_op->fvf_main_field_option_name; ?></option>
                                                                        <?php
                                                                        // If the option is selected, add a script to call the JavaScript function
                                                                        if ($selected) 
                                                                        {
                                                                        ?>
                                                                            <script>
                                                                                document.addEventListener('DOMContentLoaded', function() {
                                                                                    var dropdown = document.getElementById('apiAnswertype<?= $value->fvf_main_field_id; ?>');
                                                                                    apiDropdownChange(dropdown, '<?= $value->fvf_main_field_id; ?>');
                                                                                });
                                                                            </script>
                                                                        <?php
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="mt-3 apitype_labeldata apitype_labeldata<?= $value->fvf_main_field_id; ?>">

                                                                </div>
                                                            <?php } ?>

                                                            <?php
                                                            //@kiran@08012024 - ExternalApi related changes
                                                            if ($value->fvf_main_field_type == "ExternalApi") {
                                                            ?>
                                                                <input type="text" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="externalApiAnswer<?= $value->fvf_main_field_id; ?>" placeholder="Answer Value" value="<?= $queAnswer ?>" class="required_input form-control" value="<?= $queAnswer; ?>" required>
                                                                <button type="button" class="btn default mb-2" onclick="fetchExternalApiData(this,<?= $value->fvf_main_field_id; ?>)">Fetch
                                                                    Data</button>
                                                                <div class="mt-3 external_apidata<?= $value->fvf_main_field_id; ?>">
                                                                </div>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Radio") { ?>
                                                                <style type="text/css">
                                                                    /* HIDE RADIO */
                                                                    .img-radio {
                                                                        position: absolute;
                                                                        opacity: 0;
                                                                        width: 0;
                                                                        height: 0;
                                                                    }

                                                                    /* IMAGE STYLES */
                                                                    .radi_ans>[type=radio]+img {
                                                                        cursor: pointer;
                                                                        border: 2px solid black;
                                                                    }

                                                                    /* CHECKED STYLES */
                                                                    .radi_ans>[type=radio]:checked+img {
                                                                        outline: 2px solid #f00;
                                                                        padding: 2px;
                                                                    }
                                                                </style>

                                                                <div class="col-md-12 row">
                                                                    <?php if ($value->radio_viewtype == 1) : ?>
                                                                        <style type="text/css">
                                                                            .radio-view-button>input[type="radio"] {
                                                                                display: none !important;
                                                                                /* Hide the default radio button */
                                                                            }

                                                                            .radio-view-button {
                                                                                display: inline-block;
                                                                                padding: 10px 20px;
                                                                                background-color: #eee;
                                                                                border: 1px solid #ccc;
                                                                                cursor: pointer;
                                                                                width: 100%;
                                                                                text-align: center;
                                                                            }

                                                                            .radio-view-button>input[type="radio"]:checked+label {
                                                                                background-color: #ccc;
                                                                            }
                                                                        </style>
                                                                    <?php endif; ?>

                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                        //for remarks required option type #vipin@10Jan2023
                                                                        if ($value->is_answer_remark_required == 1) {
                                                                            $value_op->is_option_remark_required = 1;
                                                                        }
                                                                    ?>
                                                                        <div class="col-md-2 col-sm-12 radio-img-div <?= $value->radio_viewtype == 1 ? 'col-md-12' : ''; ?>">
                                                                            <?php if ($value_op->fvf_main_field_option_image) : ?>
                                                                                <label class="radi_ans ">
                                                                                    <input data-optionid='<?=$value_op->fvf_main_field_option_id?>' class="img-radio required_input" type="radio" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $value_op->fvf_main_field_option_name; ?>" idname="<?= $value_op->fvf_main_field_option_id; ?>" rel="<?= $value_op->is_notok_flag; ?>" data-rel="<?= $value->workflow_type; ?>" class="img-radio" <?= $value_op->fvf_main_field_option_name == $queAnswer ? 'checked' : '' ?>>
                                                                                    <?php
                                                                                    $a = str_replace('#', '', $value_op->is_color_flag);

                                                                                    ?>
                                                                                    <img id="<?php echo 'color_code_' . $value->fvf_main_field_id . '_' . $value_op->enable_color_code_flag . '_' . $a; ?>" onclick="imgRadioClicked(this,<?= $value->fvf_main_field_id; ?>,'<?= $value_op->enable_color_code_flag; ?>','<?= $value_op->is_color_flag; ?>', '<?= $a ?>' )" width="100" height="100" src="<?= $value_op->fvf_main_field_option_image; ?>" alt="<?= $value_op->fvf_main_field_option_name; ?>">
                                                                                    <input type="hidden" id="colorvalchangeinfo">

                                                                                </label>
                                                                            <?php else :
                                                                                $all_radio_button_id[] = $value->fvf_main_field_id;
                                                                            ?>

                                                                                <?php
                                                                                if (in_array($value_op->fvf_main_field_option_name, ["OK", "Ok"])) :
                                                                                    $accessKey = 'z';
                                                                                elseif (in_array($value_op->fvf_main_field_option_name, ["NOTOK", "NOT OK", "NotOk", "Not OK", "Not Ok"])) :
                                                                                    $accessKey = 'x';
                                                                                else :
                                                                                    $accessKey = 'c';
                                                                                endif;
                                                                                $onselect_submit = "";
                                                                                if ($value->is_submit_onselect) :
                                                                                    $onselect_submit = 'onchange="this.form.submit()"';
                                                                                endif;
                                                                                ?>

                                                                                <label class="radi_ans <?= $value->radio_viewtype == 1 ? 'radio-view-button' : ''; ?>">
                                                                                    <?php
                                                                                    $a = str_replace('#', '', $value_op->is_color_flag);
                                                                                    $isChecked = $value_op->fvf_main_field_option_name == $queAnswer;
                                                                                    ?>
                                                                                    <input clone_id="<?=$keyS?>" data-uniqueid="radioAnswertype<?= $value->fvf_main_field_id; ?>_<?=$value_op->fvf_main_field_option_id?>" data-clone_id="radioAnswertype<?= $value->fvf_main_field_id; ?>_<?=$keyS?>" <?= $onselect_submit; ?> class="required_input radioInput radioId<?= $value->fvf_main_field_id; ?>" accesskey="<?= $accessKey; ?>" type="radio" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?= $value_op->fvf_main_field_option_name; ?>" rel="<?= $value_op->is_notok_flag; ?>" data-rel="<?= $value->workflow_type; ?>" maxqnum="<?= $value->fvf_max_question_number; ?>" radiovalue="<?= $value_op->fvf_main_field_option_value; ?>" id="radioAnswertype<?= $value->fvf_main_field_id; ?>" data-optionid='<?=$value_op->fvf_main_field_option_id?>'  onchange="return radioOptionSelected(this,'<?= $value->fvf_main_field_id; ?>','<?= $value_op->enable_color_code_flag; ?>','<?= $value_op->is_color_flag; ?>', '<?= $a ?>', '<?= $value_op->is_option_remark_required; ?>')" idname="<?= $value_op->fvf_main_field_option_id; ?>" remarkcheck="<?= $value_op->is_option_remark_required; ?>" style="width: 15px;height: 15px;" <?= $isChecked ? 'checked' : '' ?>>

                                                                                    <span id="<?php echo 'color_code_' . $value->fvf_main_field_id . '_' . $value_op->enable_color_code_flag . '_' . $a; ?>"><?= $value_op->fvf_main_field_option_name; ?></span>

                                                                                    <input type="hidden" id="colorvalchangeid">
                                                                                    <?php if ($isChecked) { ?>
                                                                                        <script>
                                                                                            document.addEventListener('DOMContentLoaded', function() {
                                                                                                //var radio = document.querySelector('.radioId<?= $value->fvf_main_field_id; ?>[value="<?= $value_op->fvf_main_field_option_name; ?>"]');
                                                                                                var radio = document.querySelector('.radioInput[data-uniqueid="radioAnswertype<?= $value->fvf_main_field_id; ?>_<?=$value_op->fvf_main_field_option_id?>"][clone_id="<?=$keyS?>"]');
                                                                                                radioOptionSelected(radio, '<?= $value->fvf_main_field_id; ?>', '<?= $value_op->enable_color_code_flag; ?>', '<?= $value_op->is_color_flag; ?>', '<?= $a ?>', '<?= $value_op->is_option_remark_required; ?>',<?=$taskResponsibleId?>,'onload');
                                                                                            });
                                                                                        </script>
                                                                                    <?php } ?>
                                                                                </label>
                                                                            <?php endif; ?>
                                                                        </div>

                                                                    <?php
                                                                    }
                                                                    ?>
                                                                    <div id="radio-button-error<?= $value->fvf_main_field_id ?>" style="display: none; color: red;">Please select a value
                                                                    </div>
                                                                </div>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Checkbox") { ?>
                                                                <input type="hidden" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="checkboxquestionvalue<?= $value->fvf_main_field_id; ?>" value="">
                                                                <?php
                                                                foreach ($value->field_options as $key_op => $value_op) {
                                                                    //for remarks required option type #vipin@10Jan2023
                                                                    if ($value->is_answer_remark_required == 1) {
                                                                        $value_op->is_option_remark_required = 1;
                                                                    }
                                                                ?>
                                                                    <?php //add name tempCheckBoxAns just to work for required functionality 
                                                                    ?>
                                                                    <div class="" style="display: block;width: 100%;">
                                                                        <input type="checkbox" value="<?= $value_op->fvf_main_field_option_name; ?>" <?= in_array($value_op->fvf_main_field_option_name, $queMultipleAnswer) ? 'checked' : '' ?> style="width: 20px; height: 20px;" class="required_input checkboxquestion<?= $value->fvf_main_field_id; ?> checkboxquestion<?= $value->fvf_main_field_id; ?>_<?=$keyS?>" onclick="checkboxchecked(this,<?= $value->fvf_main_field_id; ?>)" remarkcheck="<?= $value_op->is_option_remark_required; ?>" idname="<?= $value_op->fvf_main_field_option_id; ?>" name="tempCheckBoxAns[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][]" required>&nbsp;&nbsp;&nbsp;<strong>
                                                                            <font><?= $value_op->fvf_main_field_option_name; ?></font>
                                                                        </strong>
                                                                    </div>
                                                                <?php
                                                                    if($queMultipleAnswer)
                                                                    {
                                                                        ?>
                                                                        <script>
                                                                            document.addEventListener('DOMContentLoaded', function() {
                                                                                var checkbox = document.querySelector('.checkboxquestion<?= $value->fvf_main_field_id; ?>_<?=$keyS?>[value="<?= $value_op->fvf_main_field_option_name; ?>"]');
                                                                                checkboxchecked(checkbox, '<?= $value->fvf_main_field_id; ?>');
                                                                            });
                                                                        </script>
                                                                        <?php
                                                                    }
                                                                }
                                                                ?>
                                                            <?php } ?>

                                                            <?php
                                                            if ($value->fvf_main_field_type == 'Scoring') {
                                                                //check if question of range exist in form #vipin@09May2023
                                                                $is_range = 1;
                                                                $range_que[] = $value->fvf_main_field_id;
                                                            ?>
                                                                <div class="mt-3">
                                                                    <div class="border-top-0">
                                                                        <div class="range_sliderdiv">
                                                                            <input class="required_input ex5 total_score" id="vrange_slider<?= $value->fvf_main_field_id; ?>" type="text" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" data-slider-min="<?= $value->scoring_min_range; ?>" data-slider-max="<?= $value->scoring_max_range; ?>" data-slider-step="<?= $value->scoring_step_range; ?>" data-slider-value="<?= $queAnswer ? $queAnswer : 0 ?>" maxqnum="<?= $value->fvf_max_question_number; ?>"  question-id="<?= $value->fvf_main_field_id; ?>" onchange="return rangeslidervalue(this)" />
                                                                            <div class="clone_div" clone_id="<?=$keyS?>" data-id="slider-error<?= $value->fvf_main_field_id; ?>" id="slider-error<?= $value->fvf_main_field_id; ?>" style="display: none; color: red;">Please select a value</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Attachment") { ?>
                                                                <div class="mt-3 ml-3">
                                                                    <?php
                                                                    if ($answerAttachment) {
                                                                    ?>
                                                                        <a class="draft_saved_images_<?= $value->fvf_main_field_id; ?>" href="<?= $answerAttachment ?>" target="_blank" title="click here to view in full screen">View Attachment</a>
                                                                    <?php
                                                                        $multiImageIndex++;
                                                                    }
                                                                    ?>
                                                                    <input type="hidden" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?=$queAnswer?>" id="audit_temp_file_id<?= $value->fvf_main_field_id; ?>">
                                                                    <input type="file" name="answer_attachment[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="answer_attachment_file<?= $value->fvf_main_field_id; ?>" class="required_input form-control" onchange="readFileUploadQues(this,'<?= $value->fvf_main_field_id; ?>');" <?=!$answerAttachment?'required':''?>>
                                                                </div>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Linked") { ?>
                                                                <select class="required_input form-control select2removed <?= ($value->is_sku == '1') ? 'isSkuValidation' : '' ?>" id="linkedAnswertype<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname")' required>
                                                                    <option value="">--- Select Value ---</option>
                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                        $selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';

                                                                    ?>
                                                                        <option value="<?= $value_op->fvf_main_field_option_name; ?>" idname="<?= $value_op->fvf_main_field_option_id; ?>" jsonobject='<?= json_encode($value_op); ?>' <?= $selected ?>>
                                                                            <?= $value_op->fvf_main_field_option_name; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "Shift") { ?>
                                                                <select class="required_input form-control select2removed" id="shiftAnswertype<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname")' required>
                                                                    <option value="">--- Select Shift ---</option>
                                                                    <?php
                                                                    foreach ($value->field_options as $key_op => $value_op) {
                                                                        $selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?= $value_op->fvf_main_field_option_name; ?>" idname="<?= $value_op->fvf_main_field_option_id; ?>" <?= $selected; ?>>
                                                                            <?= $value_op->fvf_main_field_option_name; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            <?php } ?>

                                                            <?php if ($value->fvf_main_field_type == "MultipleImage") { ?>
                                                                <div class="mt-3 ml-3 ">
                                                                    <label class="form-label" style="width:100%;">Answer</label>
                                                                    <div class="multiImageClone<?= $value->fvf_main_field_id; ?>">
                                                                        <div class="MultipleImageDiv<?= $value->fvf_main_field_id; ?> mb-4">
                                                                            <?php
                                                                            $multiImageIndex = 0;
                                                                            foreach ($answerMultipleImage as $img) {
                                                                                if($img)
                                                                                {
                                                                                ?>
                                                                                    <a href="<?= $img ?>" target="_blank" title="click here to view in full screen"><img src="<?= $img ?>" alt="Image" style="width:68px;margin-bottom:10px;margin-right:10px"></a>
                                                                                <?php
                                                                                }
                                                                            }
                                                                            ?>
                                                                            <br>
                                                                            <input type="hidden" class="draft_saved_images_<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][]" value="<?=$queAnswer?>" id="audit_temp_image_id<?= $value->fvf_main_field_id; ?>">
                                                                            <input type="hidden" value="<?=$queAnswer?>" class="audit_temp_image_file_cls" id="audit_temp_image_file_id<?= $value->fvf_main_field_id; ?>">
                                                                            <input type="file" multiple name="answer_multi_image[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="answer_file<?= $value->fvf_main_field_id; ?>" class="required_input form-control" onchange="readImageUploadQues(this,'<?= $value->fvf_main_field_id; ?>','<?= $value->multi_imageupload_limit; ?>');" style="width: 90%;float: left;" <?=!$answerMultipleImage?'required':''?>>
                                                                            <i class="fa fa-camera ml-3 mt-2" onclick="fnStartCamera(this,'<?= $value->fvf_main_field_id; ?>')" style="font-size:30px;"></i>
                                                                            <div class="imagepreviewdiv<?= $value->fvf_main_field_id; ?>">
                                                                            </div>
                                                                        </div>
                                                                        <!-- Camera -->
                                                                        <div class="cameraDiv<?= $value->fvf_main_field_id; ?> col-md-12 p-0" style="display:none;">
                                                                            <div class="cameraView<?= $value->fvf_main_field_id; ?> col-md-4 pl-0">
                                                                                <video id="video<?= $value->fvf_main_field_id; ?>" width="320" height="240" style="border:2px solid lightgrey;padding: 5px;" autoplay></video>
                                                                                <button type="button" class="btn btn-default" onclick="fnCapureImage(this,'<?= $value->fvf_main_field_id; ?>')" accesskey="a">Capture</button>
                                                                                <button type="button" class="btn btn-default" onclick="closeCamera(this,'<?= $value->fvf_main_field_id; ?>')">Cancel</button>
                                                                                <!-- <button type="button" class="btn btn-primary" onclick="fnUploadCapturedImages(this,'<?= $value->fvf_main_field_id; ?>')">Upload All</button> -->
                                                                            </div>
                                                                            <div class="canvasView col-md-8">
                                                                                <canvas id="capture<?= $value->fvf_main_field_id; ?>" width="500" height="300" style="display: none;"></canvas>
                                                                                <div class="cameraImagePreview<?= $value->fvf_main_field_id; ?>" style="flex-wrap: wrap;display: inline-flex;">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!-- End -->
                                                                    </div>
                                                                </div>
                                                            <?php } ?>

                                                            <!-- External icons -->
                                                            <?php //if($value->show_external_view_flag || $value->workflow_type) { 
                                                            ?>
                                                            <div class="answer-extra-options">
                                                                <input class="clone_div_show is_nc_marked_input" clone_id="<?=$keyS?>" data-id="is_nc_marked_id<?= $value->fvf_main_field_id; ?>" id="is_nc_marked_id<?= $value->fvf_main_field_id; ?>" name="is_nc_marked[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="0">
                                                                <input id="is_rnc_id<?= $value->fvf_main_field_id; ?>" name="is_rnc[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="0">
                                                                <input id="is_improvement_id<?= $value->fvf_main_field_id; ?>" name="is_improvement[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="0">
                                                                <input id="is_nc_hold<?= $value->fvf_main_field_id; ?>" name="is_nc_hold[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="0">
                                                                <input id="workflow_userids<?= $value->fvf_main_field_id; ?>" name="workflow_userids[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="">
                                                                <input id="workflow_type<?= $value->fvf_main_field_id; ?>" name="workflow_type[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="">
                                                                <input id="workflow_target_date<?= $value->fvf_main_field_id; ?>" name="workflow_target_date[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="">
                                                                <input id="workflow_ncform_id<?= $value->fvf_main_field_id; ?>" name="workflow_ncform_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="">
                                                                <input id="is_na_id<?= $value->fvf_main_field_id; ?>" name="is_na[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" type="hidden" value="0">

                                                                <!-- Added Condition on is_answer_remark_required #vipin@26Apr2023 -->
                                                                <div class="question-flags-icons">
                                                                    <?php if ($value->is_answer_remark) : ?>
                                                                        <i class="fa fa-pencil icon-flag AnswerRemarkAdd<?= $value->fvf_main_field_id; ?> <?= ($value->is_answer_remark_required) ? 'active-icon' : ''; ?>" onclick="return answerRemarkClicked(this,'<?= $value->fvf_main_field_id; ?>',<?= ($value->is_answer_remark_required) ? 'false' : 'true'; ?>)"></i>

                                                                        <!-- Check if Remark is added or not -->
                                                                        <?php if ($answerRemark) : ?>
                                                                            <script>
                                                                                // Use the same class to find the element after it has been added to the DOM
                                                                                document.addEventListener("DOMContentLoaded", function() {
                                                                                    var element = document.querySelector('.AnswerRemarkAdd<?= $value->fvf_main_field_id; ?>');
                                                                                    if (element) {
                                                                                        answerRemarkClicked(element, '<?= $value->fvf_main_field_id; ?>', <?= ($value->is_answer_remark_required) ? 'false' : 'true'; ?>);
                                                                                    }
                                                                                });
                                                                            </script>
                                                                        <?php endif; ?>
                                                                        <!-- /Check if Remark is added or not -->

                                                                    <?php endif; ?>
                                                                    <?php //if($value->is_nc_flag): 

                                                                    //$single_nc_fieldid = $other_data->is_single_nc ? $value->fvf_main_field_id : "";//@mitesh@02072024-is_sing_nc key not exist in new api
                                                                    $single_nc_fieldid = "";
                                                                    ?>
                                                                    <span clone_id="<?=$keyS?>" class="clone_div_show icon-flag NCMarked<?= $value->fvf_main_field_id; ?>" style="display: <?= ($value->is_nc_flag) ? '' : 'none' ?>;" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNCchecked(this,'<?= $value->fvf_main_field_id; ?>')"><?= $value->fvf_main_field_nc_name; ?> </span>

                                                                    <!-- Check if NC was clicked or not -->
                                                                    <?php if ($isNcMarked) : ?>
                                                                        <script>
                                                                            // Use the same class to find the element after it has been added to the DOM
                                                                            document.addEventListener("DOMContentLoaded", function() {
                                                                                var element = document.querySelector('.NCMarked<?= $value->fvf_main_field_id; ?>');
                                                                                if (element) {
                                                                                    markAsNCchecked(element, '<?= $value->fvf_main_field_id; ?>','<?=$keyS?>',<?=$taskResponsibleId?>,"A");
                                                                                }
                                                                            });
                                                                        </script>
                                                                    <?php endif; ?>
                                                                    <!-- /Check if NC was clicked or not -->

                                                                    <?php // endif;
                                                                    ?>
                                                                    <?php if ($value->is_improvement) : ?>
                                                                        <span class="icon-flag IMarked<?= $value->fvf_main_field_id; ?>" onclick="return markedAsImprovement(this,'<?= $value->fvf_main_field_id; ?>')">I</span>
                                                                        <?php
                                                                        if ($isImprovement) {
                                                                        ?>
                                                                            <script>
                                                                                // Use the same class to find the element after it has been added to the DOM
                                                                                document.addEventListener("DOMContentLoaded", function() {
                                                                                    var element = document.querySelector('.IMarked<?= $value->fvf_main_field_id; ?>');
                                                                                    if (element) {
                                                                                        markedAsImprovement(element, '<?= $value->fvf_main_field_id; ?>');
                                                                                    }
                                                                                });
                                                                            </script>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    <?php endif; ?>
                                                                    <?php if ($value->is_rnc) : ?>
                                                                        <span class="icon-flag RNCMarked<?= $value->fvf_main_field_id; ?>" onclick="return isRNCMarked(this,'<?= $value->fvf_main_field_id; ?>')">RNC</span>
                                                                        <?php
                                                                        if ($isRNC) {
                                                                        ?>
                                                                            <script>
                                                                                // Use the same class to find the element after it has been added to the DOM
                                                                                document.addEventListener("DOMContentLoaded", function() {
                                                                                    var element = document.querySelector('.RNCMarked<?= $value->fvf_main_field_id; ?>');
                                                                                    if (element) {
                                                                                        isRNCMarked(element, '<?= $value->fvf_main_field_id; ?>');
                                                                                    }
                                                                                });
                                                                            </script>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    <?php endif; ?>
                                                                    <?php if ($value->is_na) : ?>
                                                                        <span class="icon-flag NAMarked<?= $value->fvf_main_field_id; ?> clone_div_show" clone_id="<?=$keyS?>" onclick="return isNAMarked(this,'<?= $value->fvf_main_field_id; ?>','<?=$value->fvf_main_field_type?>')">NA</span>
                                                                        <?php
                                                                        if ($isNa) {
                                                                        ?>
                                                                            <script>
                                                                                // Use the same class to find the element after it has been added to the DOM
                                                                                document.addEventListener("DOMContentLoaded", function() {
                                                                                    var element = document.querySelector('.NAMarked<?= $value->fvf_main_field_id; ?>[clone_id="<?=$keyS?>"]');
                                                                                    if (element) {
                                                                                        isNAMarked(element, '<?= $value->fvf_main_field_id; ?>','<?=$value->fvf_main_field_type?>');
                                                                                    }
                                                                                });
                                                                            </script>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    <?php endif; ?>
                                                                </div>

                                                                <div class="relationalQuesAnswer">
                                                                    <?php
                                                                    // echo "<pre>";
                                                                    // print_r($value);
                                                                    // echo "</pre>";
                                                                    ?>
                                                                    <input type="hidden" name="[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][]" value="<?= $answer_number_values; ?>">
                                                                    <div id="AnswerNumberDiv<?= $value->fvf_main_field_id; ?>" class="mt-3 ml-3" style="display: <?= $value->is_number_value ? 'block' : 'none'; ?>;">
                                                                    <?php
                                                                    $anvLoop = 0;
                                                                    $anvCount = count($answer_number_values_array); 
                                                                    foreach($answer_number_values_array as $anv)
                                                                    {
                                                                        if($anvLoop == 0)
                                                                        {
                                                                        ?>
                                                                        <label class="form-label"><?= $value->number_value_label ? $value->number_value_label : 'Number Value';?></label><!-- @shraddha@15062024 --->
                                                                        <div class="clone_div_show AnswerNumberFieldDiv<?= $value->fvf_main_field_id; ?>" clone_id="<?=$keyS?>">
                                                                            <input type="<?=$value->is_number_value==1?'number':'text'?>" name="answer_number_value[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][]" clone_id="<?=$keyS?>" class="form-control number_value_field answer_number_field_<?= $value->fvf_main_field_id; ?> mb-2" data-number-type="<?= $value->is_number_value ?>" value="<?=$answer_number_values_array[$anvLoop]?>"/>
                                                                        </div>
                                                                        <button type="button" class="btn btn-primary mt-2 clone_div_show" clone_id="<?=$keyS?>" onclick="cloneNumberValue(this,<?= $value->fvf_main_field_id; ?>)">Add New</button>
                                                                        <?php
                                                                        }
                                                                        else
                                                                        {
                                                                            ?>
                                                                            <script>
                                                                                document.addEventListener("DOMContentLoaded", function() {
                                                                                    cloneNumberValue(null,<?= $value->fvf_main_field_id; ?>,"<?=$answer_number_values_array[$anvLoop]?>","<?=$keyS?>");
                                                                                });
                                                                            </script>
                                                                            <?php
                                                                        }
                                                                        $anvLoop++;
                                                                    }
                                                                    ?>
                                                                    </div>

                                                                    <!-- @maulik@21062024 -->
                                                                    <?php //@Nilesh@31072026#DynamicRenamingAttachmentLabel
                                                                    $attachmentLabel = !empty($value->attachment_label) ? $value->attachment_label : 'Attachment';
                                                                    ?>
                                                                    <div id="AnswerAttachmentDiv<?= $value->fvf_main_field_id; ?>" class="mt-3 ml-3" style="display: <?= $value->enable_attachment ? 'block' : 'none'; ?>;">
                                                                        <label class="form-label"><?= $attachmentLabel ?> <?php
                                                                        if($answerAttachmentFileUrl)
                                                                        {
                                                                            ?>
                                                                            <a class="mb-10" href="<?= $answerAttachmentFileUrl ?>" target="_blank" title="click here to view in full screen">View Attachment</a>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                        </label>
                                                                        <div id="AnswerAttachmentFieldDiv<?= $value->fvf_main_field_id; ?>">
                                                                            <input type="hidden" value="<?= $answerAttachmentFile ?>" name="answer_attachment[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="audit_temp_file_id<?= $value->fvf_main_field_id; ?>">
                                                                            <input type="file" id="answer_image<?=$value->fvf_main_field_id;?>" name="answer_enable_attachment[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" onchange="readEnableAttachmentFileUploadQues(this,'<?= $value->fvf_main_field_id; ?>')" class="required_input form-control" <?= ($value->enable_attachment == 1 && !$answerAttachmentFile) ? 'required' : '' ?>/>
                                                                        </div>
                                                                        <!-- <button type="button" class="btn btn-primary mt-2" onclick="cloneNumberValue(<?= $value->fvf_main_field_id; ?>)">Add
                                                                            new</button> -->
                                                                    </div>
                                                                    <!-- end -->
                                                                </div>
                                                                
                                                                <div data-id="AnswerRemarkDiv<?= $value->fvf_main_field_id; ?>" clone_id="<?=$keyS?>" id="AnswerRemarkDiv<?= $value->fvf_main_field_id; ?>" class="answer_remark_div clone_div mt-3 ml-3" is_answer_remark_require="<?= ($value->is_answer_remark_required)?>" style="display: <?= ($value->is_answer_remark_required) ? 'block asdfsaf' : 'none'; ?>;">
                                                                    <!-- <textarea name="answer_remark[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="form-control" <?= $value->is_answer_remark_required ? 'required' : ''; ?>></textarea> -->
                                                                    <label class="form-label">Remark</label>
                                                                    <textarea data-id="answer_remark<?= $value->fvf_main_field_id; ?>_<?=$keyS?>" id="answer_remark<?= $value->fvf_main_field_id; ?>" name="answer_remark[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="required_input form-control" <?= ($value->is_answer_remark_required) ? 'required' : ''; ?>><?= $answerRemark ?></textarea>
                                                                    <input type="button" name="Clear" class="btn btn-alert mt-2" value="Clear" onclick="return isRemarkClear(this,'<?= $value->fvf_main_field_id; ?>','<?=$keyS?>')">
                                                                    <!-- <span  onclick="return isRemarkClear(this,'<?= $value->fvf_main_field_id; ?>')">Clear</span> -->
                                                                     <?php
                                                                     if($answerRemark || $value->is_answer_remark_required)
                                                                     {
                                                                        ?>
                                                                        <script type="text/javascript">
                                                                        // Call checkFormValidation function on page load
                                                                        document.addEventListener('DOMContentLoaded', function() {
                                                                            var inputElement = document.querySelector('[data-id="numberidv<?= $value->fvf_main_field_id; ?>"][clone_id="<?=$keyS?>"]');
                                                                            checkFormValidation(inputElement, {
                                                                                is_answer_remark_required: <?= $value->is_answer_remark_required; ?>,
                                                                                is_number_range: <?= $value->is_number_range; ?>,
                                                                                number_min_range: <?= $value->number_min_range; ?>,
                                                                                number_max_range: <?= $value->number_max_range; ?>,
                                                                                question_id: <?= $value->fvf_main_field_id; ?>,
                                                                                is_nc_flag: <?= $value->is_nc_flag; ?>
                                                                            },
                                                                            '<?=json_encode($validation_fields)?>',
                                                                            'AnswerRemarkDiv<?= $value->fvf_main_field_id; ?>'
                                                                            );
                                                                        });
                                                                    </script>
                                                                        <?php
                                                                     }
                                                                     ?>
                                                                </div>

                                                                <?php
                                                                if(false)
                                                                { //@mitesh@02072024- HTML commented code wrapped by if false so it wont render in DOM
                                                                ?>
                                                                <!--//commented:@kiran@11082023 <div id="NCmarkedDiv<?= $value->fvf_main_field_id; ?>" class="mt-3 ml-3" style="display: none;">
                                                                    <div id="task_res_divworkflow<?= $value->fvf_main_field_id; ?>" class="mb-2" style="display: none;">
                                                                        <strong>Responsibility Name</strong> : <span class="responsibilityname_span"><?= $value->task_responsibility_name_workflow; ?></span>
                                                                    </div>																
                                                                    <?php if (($value->is_nc_label_first == true) || ($value->is_nc_label_second == true) || ($value->is_nc_label_third == true)  || ($value->is_nc_label_fourth == true)) : ?>
                                                                    <div id="target_date_divworkflow<?= $value->fvf_main_field_id; ?>" class="mb-2" style="display: block;">
                                                                        <strong>Select Nc Type</strong>                       
                                                                        <div class="question-flags-icons">
                                                                            <input type="hidden" name="marked_nc_type[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="marked_nc_type<?= $value->fvf_main_field_id; ?>" value="0">
                                                                            <?php if ($value->is_nc_label_first == 1) : ?>
                                                                            <span class="icon-flag-new markAsNcTypeFirst<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeFirst<?= $value->fvf_main_field_id; ?>" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 1)"> <span style="color: #575962;"> <?= $value->is_nc_label_first == 1 && $value->is_nc_label_name_type1 != '' ? $value->is_nc_label_name_type1 : 'Nc Label Type 1'; ?> </span></span>
                                                                            <?php endif; ?>
                                                                            <?php if ($value->is_nc_label_second == 1) : ?>
                                                                            <span class="icon-flag-new markAsNcTypeSecond<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeSecond<?= $value->fvf_main_field_id; ?>" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 2)"> <span style="color: #575962;"> <?= $value->is_nc_label_second == 1 && $value->is_nc_label_name_type2 != '' ? $value->is_nc_label_name_type2 : 'Nc Label Type 2'; ?> </span> </span>
                                                                            <?php endif; ?>
                                                                            <?php if ($value->is_nc_label_third == 1) : ?>
                                                                            <span class="icon-flag-new markAsNcTypeThird<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeThird<?= $value->fvf_main_field_id; ?>" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 3)"> <span style="color: #575962;"> <?= $value->is_nc_label_third == 1 && $value->is_nc_label_name_type3 != '' ? $value->is_nc_label_name_type3 : 'Nc Label Type 3'; ?></span> </span>
                                                                            <?php endif; ?>
                                                                            <?php if ($value->is_nc_label_fourth == 1) : ?>
                                                                            <span class="icon-flag-new markAsNcTypeFourth<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeFourth<?= $value->fvf_main_field_id; ?>" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 4)"> <span style="color: #575962;"> <?= $value->is_nc_label_fourth == 1 && $value->is_nc_label_name_type4 != '' ? $value->is_nc_label_name_type4 : 'Nc Label Type 4'; ?></span> </span>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>  <br> 
                                                        
                                                                    <?php endif; ?>
                                                                    <div id="target_date_divworkflow<?= $value->fvf_main_field_id; ?>" class="mb-2" style="display: none;">
                                                                        <strong>Target Date</strong> : <span class="targetdate_span"><?= $value->task_target_date_workflow; ?></span>
                                                                    </div>
                                                                    <div id="task_responsiblitylist_divworkflow<?= $value->fvf_main_field_id; ?>" class="mb-2" style="display: none;">
                                                                        <label class="form-label">Task Responsibility</label>
                                                                        <select name="task_responsibility_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="form-control" id="task_responsibility_id<?= $value->fvf_main_field_id; ?>" style="width: 100%;">
                                                                            <option value=""></option>
                                                                            <?php
                                                                            foreach ($value->workflow_users as $keyRes => $value_res) {
                                                                            ?>
                                                                            <option value="<?= $value_res->user_id; ?>"><?= $value_res->name; ?></option>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>

                                                                    <div class="targetdate-div mb-3" id="target_date_div<?= $value->fvf_main_field_id; ?>" style="display: none;">
                                                                        <label class="form-label">Target Date</label>
                                                                        <input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]">
                                                                    </div>
                                                                    <div class="taskreponsibility-div mb-3" id="task_res_div<?= $value->fvf_main_field_id; ?>" style="display: none;">
                                                                        <label class="form-label">Task Responsibility</label>
                                                                        <select name="task_responsibility_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="form-control select2removed ncusers_cls" id="select-task_responsibility_id<?= $value->fvf_main_field_id; ?>" style="width: 100%;" required>
                                                                            <option value=""></option>
                                                                            <?php
                                                                            foreach ($responsibility_list as $keyRes => $value_res) {
                                                                            ?>
                                                                            <option value="<?= $value_res->user_id; ?>"><?= $value_res->name; ?></option>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="nc-remark-div" style="display: <?= $value->is_countermeasure_required ? 'block' : 'none'; ?>">
                                                                        <label class="form-label">Suggested Counter Measure</label>
                                                                        <textarea name="nc_remark[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="form-control"></textarea>
                                                                    </div>
                                                                    <div class="mt-2" style="display: <?= $value->is_nc_hold ? 'block' : 'none'; ?>">
                                                                        <span class="icon-flag NCHoldMarked<?= $value->fvf_main_field_id; ?>" onclick="return markedASNcHold(this,'<?= $value->fvf_main_field_id; ?>')">NC HOLD</span>
                                                                    </div>
															    </div> -->
                                                                <?php
                                                                }
                                                                ?>

                                                                <div data-id="NCmarkedDiv<?= $value->fvf_main_field_id; ?>" clone_id="<?=$keyS?>" id="NCmarkedDiv<?= $value->fvf_main_field_id; ?>" class="clone_div mt-3 ml-3 NCmarkedDiv" style="display: none;">
                                                                    <div class="action-workflow-div hide">
                                                                        <div id="workflow_usernames_div" class="mb-2" style="display: none;">
                                                                            <strong>Responsibility Name</strong> : <span></span>
                                                                        </div>
                                                                        <div id="workflow_targetdate_div" class="workflow_targetdate_div mb-2" style="display: none;">
                                                                            <strong>Target Date</strong> : <span></span>
                                                                        </div>
                                                                        <div id="workflow_userselection_div" class="mb-2">
                                                                            <label class="form-label">Task
                                                                                Responsibility</label>
                                                                            <select name="workflow_manual_user_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="form-control DynamicSelect" style="width: 100%;">
                                                                                <option value=""></option>
                                                                            </select>
                                                                        </div>
                                                                        <div id="workflow_targetselection_div" clone_id="<?=$keyS?>" class="wflow_target mb-2 clone_div" >
                                                                            <label class="form-label">Target Date</label>
                                                                            <input type="text" class="form-control m_datepicker_date_targetdate" name="workflow_manual_targetdate[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]">
                                                                        </div>
                                                                    </div>
                                                                    <?php if (($value->is_nc_label_first == true) || ($value->is_nc_label_second == true) || ($value->is_nc_label_third == true)  || ($value->is_nc_label_fourth == true)) : ?>
                                                                        <div class="nctypediv">
                                                                            <strong>Select Nc Type</strong>
                                                                            <div class="question-flags-icons">
                                                                                <input type="hidden" name="marked_nc_type[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="marked_nc_type<?= $value->fvf_main_field_id; ?>" value="0">
                                                                                <?php if ($value->is_nc_label_first == 1) : ?>
                                                                                    <span class="icon-flag-new markAsNcTypeFirst<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeFirst<?= $value->fvf_main_field_id; ?>" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 1)">
                                                                                        <span style="color: #575962;">
                                                                                            <?= $value->is_nc_label_first == 1 && $value->is_nc_label_name_type1 != '' ? $value->is_nc_label_name_type1 : 'Nc Label Type 1'; ?>
                                                                                        </span></span>
                                                                                <?php endif; ?>
                                                                                <?php if ($value->is_nc_label_second == 1) : ?>
                                                                                    <span class="icon-flag-new markAsNcTypeSecond<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeSecond<?= $value->fvf_main_field_id; ?>" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 2)">
                                                                                        <span style="color: #575962;">
                                                                                            <?= $value->is_nc_label_second == 1 && $value->is_nc_label_name_type2 != '' ? $value->is_nc_label_name_type2 : 'Nc Label Type 2'; ?>
                                                                                        </span> </span>
                                                                                <?php endif; ?>
                                                                                <?php if ($value->is_nc_label_third == 1) : ?>
                                                                                    <span class="icon-flag-new markAsNcTypeThird<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeThird<?= $value->fvf_main_field_id; ?>" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 3)">
                                                                                        <span style="color: #575962;">
                                                                                            <?= $value->is_nc_label_third == 1 && $value->is_nc_label_name_type3 != '' ? $value->is_nc_label_name_type3 : 'Nc Label Type 3'; ?></span>
                                                                                    </span>
                                                                                <?php endif; ?>
                                                                                <?php if ($value->is_nc_label_fourth == 1) : ?>
                                                                                    <span class="icon-flag-new markAsNcTypeFourth<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeFourth<?= $value->fvf_main_field_id; ?>" rel="<?= $value->workflow_type; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 4)">
                                                                                        <span style="color: #575962;">
                                                                                            <?= $value->is_nc_label_fourth == 1 && $value->is_nc_label_name_type4 != '' ? $value->is_nc_label_name_type4 : 'Nc Label Type 4'; ?></span>
                                                                                    </span>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <!-- Workflow Data -->
                                                                    <div class="action-div-normal">
                                                                        <div class="targetdate-div mb-3" id="target_date_div<?= $value->fvf_main_field_id; ?>">
                                                                            <label class="form-label">Target Date</label>
                                                                            <input type="text" class="required_input form-control m_datepicker_date_targetdate" name="task_target_date[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" value="<?=$taskTargetDate;?>">
                                                                        </div>
                                                                        <div class="taskreponsibility-div mb-3 taskreponsibility-div-<?=$keyS?>" id="task_res_div<?= $value->fvf_main_field_id; ?>">
                                                                            <label class="form-label">Task Responsibility</label>
                                                                            <select name="task_responsibility_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="select_task_responsibility required_input form-control select2removed ncusers_cls" clone_id="<?=$keyS?>" question_id="<?= $value->fvf_main_field_id; ?>" id="select-task_responsibility_id<?= $value->fvf_main_field_id; ?>" style="width: 100%;" required>
                                                                                <option value="" selected disabled>-- Select --</option>
                                                                                <?php
                                                                                foreach ($responsibility_list as $keyRes => $value_res) {
                                                                                ?>
                                                                                    <option value="<?= $value_res->user_id; ?>" <?= $value_res->user_id == $taskResponsibleId ? 'selected' : '' ?>>
                                                                                        <?= $value_res->name; ?></option>
                                                                                <?php
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="action-div-forall">
                                                                        <div class="nc-remark-div" style="display: <?= $value->is_countermeasure_required ? 'block' : 'none'; ?>">
                                                                            <label class="form-label">Suggested Counter
                                                                                Measure</label>
                                                                            <textarea name="nc_remark[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" class="form-control"></textarea>
                                                                        </div>
                                                                        <div class="mt-2" style="display: <?= $value->is_nc_hold ? 'block' : 'none'; ?>">
                                                                            <span class="icon-flag NCHoldMarked<?= $value->fvf_main_field_id; ?>" onclick="return markedASNcHold(this,'<?= $value->fvf_main_field_id; ?>')">NC
                                                                                HOLD</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php //} 
                                                            ?>

                                                            <?php if ($value->image_attachment) : ?>
                                                                <div class=""> <!-- @mitesh@saveasdraft removed class mt-3 ml-3 --> 
                                                                    <?php if ($value->is_local_directory && $value->local_directory_path) : ?>
                                                                        <?php $fvf_main_field_id_is_dir = $value->fvf_main_field_id; ?>
                                                                        <input type="hidden" id="local_directory_path<?= $value->fvf_main_field_id; ?>" value="<?= $value->local_directory_path; ?>">
                                                                        <div class="directoryImagesDiv<?= $value->fvf_main_field_id; ?>">
                                                                            <input type="hidden" name="is_local_directory[<?= $fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $fvf_main_field_id; ?>]" value="<?= $value->is_local_directory; ?>">
                                                                            <div class="load-directory-images<?= $value->fvf_main_field_id; ?> row col-md-12">
                                                                                <!-- Ajax content -->
                                                                            </div>
                                                                        </div>
                                                                    <?php else : ?>
                                                                        <div class="row col-md-12 mt-4">
                                                                            <?php
                                                                            if($answerImage)
                                                                            {
                                                                                foreach($answerImageUrl as $ansImg)
                                                                                {
                                                                                ?>
                                                                                    <a class="mr-2 draft_saved_images_<?= $value->fvf_main_field_id; ?>" href="<?= $ansImg ?>" target="_blank" title="click here to view in full screen">
                                                                                        <img src="<?= $ansImg ?>" alt="Image" style="height:68px;margin-bottom:10px;float:left">
                                                                                    </a>
                                                                                <?php
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                        <div class="answerImageClone<?= $value->fvf_main_field_id; ?>">
                                                                            <div class="AnswerImageDiv<?= $value->fvf_main_field_id; ?> mb-4">
                                                                                
                                                                                <input type="hidden" name="audit_temp_image[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][]" value="<?=$answerImage;?>" class="audit_temp_image_cls" id="audit_temp_image_id<?= $value->fvf_main_field_id; ?>">
                                                                                <input type="hidden" value="" class="audit_temp_image_file_cls" id="audit_temp_image_file_id<?= $value->fvf_main_field_id; ?>">
                                                                                <input type="file" name="answer_image[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>]" id="answer_file<?= $value->fvf_main_field_id; ?>" class="required_input form-control" onchange="readImageUploadQues(this,'<?= $value->fvf_main_field_id; ?>');" <?= $value->image_attachment_mandatory ? "required" : ""; ?> style="width: 90%;float: left;">
                                                                                <i class="fa fa-camera ml-3 mt-2" onclick="fnStartCamera(this,'<?= $value->fvf_main_field_id; ?>')" style="font-size:30px;"></i>
                                                                                <div class="imagepreviewdiv<?= $value->fvf_main_field_id; ?>">
                                                                                </div>
                                                                            </div>
                                                                            <!-- Camera -->
                                                                            <div class="cameraDiv<?= $value->fvf_main_field_id; ?> col-md-12 p-0" style="display:none;">
                                                                                <!-- Add field id to hide only camera #vipin@12may2023 -->
                                                                                <div class="cameraView<?= $value->fvf_main_field_id; ?> col-md-4 pl-0">
                                                                                    <video id="video<?= $value->fvf_main_field_id; ?>" width="320" height="240" style="border:2px solid lightgrey;padding: 5px;" autoplay></video>
                                                                                    <button type="button" class="btn btn-default" onclick="fnCapureImage(this,'<?= $value->fvf_main_field_id; ?>')" accesskey="a">Capture</button>
                                                                                    <button type="button" class="btn btn-default" onclick="closeCamera(this,'<?= $value->fvf_main_field_id; ?>')">Cancel</button>
                                                                                    <!-- <button type="button" class="btn btn-primary" onclick="fnUploadCapturedImages(this,'<?= $value->fvf_main_field_id; ?>')">Upload All</button> -->
                                                                                </div>
                                                                                <div class="canvasView col-md-8">
                                                                                    <canvas id="capture<?= $value->fvf_main_field_id; ?>" width="500" height="300" style="display: none;"></canvas>
                                                                                    <div class="cameraImagePreview<?= $value->fvf_main_field_id; ?>" style="flex-wrap: wrap;display: inline-flex;">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <!-- End -->
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php endif; ?>

                                                            <!-- End external icons -->
                                                            
                                                            <!-- @mitesh@02072024-Hide Question Functionlity-->
                                                            <?php
                                                            if ($value->fvf_main_field_type == "Dropdown"){
                                                            ?>
                                                            <div class="hidden-question-list hidden-question-list-<?=$value->fvf_main_field_id?>" clone_id="<?=$keyS?>">
                                                                
                                                            </div>
                                                            <?php
                                                            }
                                                            ?>
                                                            <!-- @end@mitesh@02072024-Hide Question Functionlity-->
                                                            
                                                            <!-- Hide Question Functionlity OLD CODE -->
                                                            <?php
                                                            if(false)
                                                            {
                                                                //@mitesh@02072024-Hide question old code inside false conditon so it wont render
                                                                if ($value->fvf_main_field_type == "Dropdown") :
                                                                    foreach ($value->field_options as $key_op => $value_op) :
                                                                        if ($value_op->option_questions) :
                                                                ?>
                                                                            <div class="hide-questions-div<?= $value->fvf_main_field_id; ?> hide-questions-div-section<?= $value_sec->fvf_section_id; ?> mt-3 ml-3" id="hidequestiondiv<?= $value_op->fvf_main_field_option_id; ?>" style="display: none;">
                                                                                <hr>
                                                                                <?php foreach ($value_op->option_questions as $key_oqqn => $value_opqn_qn) : $numberidqop = $key_oqqn + 1; ?>
                                                                                    <div class="question-div">

                                                                                        <input type="hidden" name="opt_question_id[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->opt_question_id; ?>">
                                                                                        <input type="hidden" name="opt_question_name[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->opt_question_name; ?>">
                                                                                        <input type="hidden" name="answer_type[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->answer_type; ?>">

                                                                                        <div class="question-name">
                                                                                            <label class="form-label" style="width: 100%;text-align: left;">
                                                                                                <strong><?= $numberidqop; ?>:&nbsp;<?= $value_opqn_qn->opt_question_name; ?></strong>
                                                                                            </label>
                                                                                        </div>
                                                                                        <div class="question-ans-options ml-3">
                                                                                            <?php
                                                                                            $optQueAns = "";
                                                                                            if (isset($value_opqn_qn->answer_object_hide) && isset($value_opqn_qn->answer_object_hide->answer)) {
                                                                                                $optQueAns = $value_opqn_qn->answer_object_hide->answer;
                                                                                            }
                                                                                            ?>
                                                                                            <?php if ($value_opqn_qn->answer_type == "Textbox") { ?>
                                                                                                <input type="text" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input form-control hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" required>
                                                                                            <?php } ?>

                                                                                            <?php if ($value_opqn_qn->answer_type == "Number") { ?>
                                                                                                <input type="number" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input form-control hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" required>
                                                                                            <?php } ?>

                                                                                            <?php if ($value_opqn_qn->answer_type == "Date") { ?>
                                                                                                <input type="text" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="form-control m_datetimepicker_date hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" required>
                                                                                            <?php } ?>

                                                                                            <?php if ($value_opqn_qn->answer_type == "DateTime") { ?>
                                                                                                <input type="text" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input  form-control m_datetimepicker_datetime hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" required>
                                                                                            <?php } ?>
                                                                                            <?php if ($value_opqn_qn->answer_type == "Dropdown") { ?>
                                                                                                <select class="required_input form-control select2removed hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" id="option_question_dropdownAnswer<?= $value->fvf_main_field_id; ?>" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" style="width: 100%;" required>
                                                                                                    <option value="">--- Select Answer ---</option>
                                                                                                    <?php
                                                                                                    foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                                                                                                    ?>
                                                                                                        <option value="<?= $value_oqqnop->ans_opt_question_name; ?>" <?= $value_oqqnop->ans_opt_question_name == $optQueAns ? 'selected' : '' ?>>
                                                                                                            <?= $value_oqqnop->ans_opt_question_name; ?>
                                                                                                        </option>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                </select>
                                                                                            <?php } ?>
                                                                                            <?php if ($value_opqn_qn->answer_type == "Radio") { ?>
                                                                                                <?php
                                                                                                foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                                                                                                ?>
                                                                                                    <div class="RadioDiv row">
                                                                                                        <div class="col-1">
                                                                                                            <input type="radio" class="hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_oqqnop->ans_opt_question_name; ?>" <?= $value_oqqnop->ans_opt_question_name == $optQueAns ? 'checked' : '' ?> required>
                                                                                                        </div>
                                                                                                        <div class="col-10">
                                                                                                            <label class="" style=""><?= $value_oqqnop->ans_opt_question_name; ?></label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                <?php
                                                                                                }
                                                                                                ?>
                                                                                            <?php } ?>

                                                                                            <?php if ($value_opqn_qn->answer_type == "Checkbox") { ?>
                                                                                                <?php
                                                                                                $optQueAnsCheckbox = explode(",", $optQueAns);
                                                                                                ?>
                                                                                                <input type="hidden" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" class="required_input checkboxquestionvalueopqn<?= $value_opqn_qn->opt_question_id; ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" value="">
                                                                                                <?php
                                                                                                foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                                                                                                ?>
                                                                                                    <div class="" style="display: block;width: 100%;">
                                                                                                        <input type="checkbox" value="<?= $value_oqqnop->ans_opt_question_name; ?>" <?= in_array($value_oqqnop->ans_opt_question_name, $optQueAnsCheckbox) ? 'checked' : '' ?> style="width: 20px; height: 20px;" class="checkboxquestionopquestion<?= $value_opqn_qn->opt_question_id; ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" onclick="checkboxcheckedoptionquestion(this,<?= $value_opqn_qn->opt_question_id; ?>)">&nbsp;&nbsp;&nbsp;<strong>
                                                                                                            <font>
                                                                                                                <?= $value_oqqnop->ans_opt_question_name; ?>
                                                                                                            </font>
                                                                                                        </strong>
                                                                                                    </div>
                                                                                                <?php
                                                                                                }
                                                                                                ?>
                                                                                            <?php } ?>

                                                                                            <?php
                                                                                            if ($value_opqn_qn->answer_type == 'Scoring') {
                                                                                            ?>
                                                                                                <div class="mt-3">
                                                                                                    <div class="border-top-0">
                                                                                                        <div class="range_sliderdiv">
                                                                                                            <input class="ex5 hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" type="text" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" data-slider-min="<?= $value_opqn_qn->scoring_min_range; ?>" data-slider-max="<?= $value_opqn_qn->scoring_max_range; ?>" data-slider-step="<?= $value_opqn_qn->scoring_step_range; ?>" data-slider-value="" />
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            <?php } ?>

                                                                                            <?php if ($value_opqn_qn->answer_type == "Material") { ?>
                                                                                                <select class="form-control select2removed hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" id="materialAnswerTypeMainHide<?= $value_opqn_qn->opt_question_id; ?>" onchange="materialSelected(this,'MainHide','<?= $value_opqn_qn->opt_question_id; ?>')" style="width: 100%;" required>
                                                                                                    <option value="">--- Select Answer ---</option>
                                                                                                    <?php
                                                                                                    foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                                                                                                    ?>
                                                                                                        <option value="<?= $value_oqqnop->ans_opt_question_name; ?>" data-id="<?= $value_oqqnop->ans_opt_question_id; ?>">
                                                                                                            <?= $value_oqqnop->ans_opt_question_name; ?>
                                                                                                        </option>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                </select>
                                                                                                <div class="materialqtydiv mt-3" id="materialqtyDivMainHide<?= $value_opqn_qn->opt_question_id; ?>" style="display: none;">
                                                                                                    <button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'MainHide','<?= $value_opqn_qn->opt_question_id; ?>')">Fetch
                                                                                                        Quantity</button>
                                                                                                    <p class="material-qtylabel" id="materialQtyLabelMainHide<?= $value_opqn_qn->opt_question_id; ?>">
                                                                                                    </p>
                                                                                                </div>
                                                                                                <?php if ($value_opqn_qn->is_value) : ?>
                                                                                                    <div class="mt-2">
                                                                                                        <input type="text" name="is_value_hideq[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" placeholder="Material Value" value="" class="form-control" required>
                                                                                                    </div>
                                                                                                <?php endif; ?>

                                                                                            <?php } ?>

                                                                                            <?php if ($value_opqn_qn->answer_type == "Image") { ?>
                                                                                                <div class="mt-3 ml-3">
                                                                                                    <input type="hidden" name="option_question_answer[<?= $value_sec->fvf_section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $value->fvf_main_field_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="" class="audit_temp_image_cls" id="audit_temp_image_id<?= $value->fvf_main_field_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>">
                                                                                                    <input type="file" id="answer_file<?= $value->fvf_main_field_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>" class="form-control" onchange="readImageUploadQues(this,'<?= $value->fvf_main_field_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>');" <?= $value_opqn_qn->image_attachment_mandatory ? "required" : ""; ?>>
                                                                                                    <img id="imagepreview<?= $value->fvf_main_field_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>" src="" alt="" />
                                                                                                </div>
                                                                                            <?php } ?>

                                                                                        </div>
                                                                                    </div>
                                                                                <?php endforeach; ?>
                                                                            </div>
                                                                <?php
                                                                        endif;
                                                                    endforeach;
                                                                endif;
                                                            }
                                                            ?>
                                                            <!-- Hide question end -->

                                                        </div>

                                                        <?php if ($value->fvf_main_field_image) : ?>
                                                            <div class="ques-img mt-3 ml-3">
                                                                <img src="<?= $value->fvf_main_field_image; ?>" style="max-width: 90%;" class="mb-3">
                                                            </div>
                                                        <?php endif; ?>

                                                        <?php // add video reference #vipin@23May2023
                                                        if ($value->fvf_main_field_video) : ?>
                                                            <div class="ques-img mt-3 ml-3">
                                                                <video src="<?= $value->fvf_main_field_video; ?>" controls style="width: 80%;"></video>
                                                            </div>
                                                        <?php endif; ?>

                                                        <?php // add pdf reference #vipin@22June2023 height="700px" width="500" 
                                                        if ($value->fvf_main_field_pdf) : ?>
                                                            <div class="ques-img mt-3 ml-3">
                                                                <embed src="<?= $value->fvf_main_field_pdf; ?>" type="application/pdf" style="width: 80%;height:700px;">
                                                            </div>
                                                        <?php endif; ?>

                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                        } #End of section loop
                                        ?>
                                    </div>

                                    <div id="cloneAppendDiv<?= $value_sec->fvf_section_id; ?>_<?=$keyS?>" style="width: 100%;"></div>
                                    <!-- Repeat Question -->
                                    <?php if ($value_sec->is_repeat_section && $showRepeatSectionButton) 
                                    {
                                        $repeat_label = !empty($value_sec->is_repeat_label) ? $value_sec->is_repeat_label : 'Repeat Section';
                                        ?>
                                        <div class="row col-md-12 ml-0">
                                            <button type="button" class="btn default" onclick="return repeatSection(this,<?= $value_sec->fvf_section_id; ?>,'<?= $repeat_label ?>','<?=$keyS?>')"><i class="fa fa-plus mr-2"></i><?= $repeat_label ?></button> <span class="mt-2">
                                                <span class="repeatCountNumberBtn<?= $value_sec->fvf_section_id; ?> repeatCountBtn"><?=($uniqueSectionCount+1)?></span></span>
                                        </div>
                                        <?php 
                                    }
                                    ?>
                                    <!-- End -->
                                </div>
                            <?php
                            }
                            ?>
                            <?php if ($is_signature == 1 && !$fvf_main_audit_id) : ?>
                                <div class="col-md-8 row">
                                    <label class="col-form-label">Auditor Signature</label>
                                    <div class="m-signature-pad">
                                        <div class="m-signature-pad--body">
                                            <canvas id="signature-pad" class="signature-pad" width="700" height="250"></canvas>
                                            <input type="hidden" name="auditor_signature" id="auditor_signature" value="">
                                        </div>
                                        <button type="button" class="btn" id="clear_signature" style="float: right;">Clear</button>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>

                        <?php if (!$other_data->is_hide_submit_btn) : ?>
                            <div class="m-portlet__foot m-portlet__foot--fit" style="margin-top: 2%;">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-md-12 col-sm-12">
                                            <button type="Submit" class="btn m-btn--pill btn-primary btn-lg m-btn m-btn--custom" id="submitBtn" onclick="fnCheckRpnValue(event)">
                                                Submit
                                            </button>
                                            <?php
                                            if($show_save_as_draft) #@mitesh-before_saveasdraft
                                            {
                                                //@mitesh-saveasdraft
                                            ?>
                                            <button type="button" class="btn m-btn--pill btn-lg m-btn m-btn--custom" id="draftBtn">
                                                Save as Draft
                                            </button>
                                            <?php
                                            }
                                            ?>
                                            <span id="timer"></span>
                                            <?php if ($is_secondary) {
                                                $back_url = $previous_url;
                                            } else {
                                                if (!empty($redirect_url)) {
                                                    $back_url = $redirect_url;
                                                } else {
                                                    $back_url = site_url() . 'admin/web/formviaform/main/formlist';
                                                }
                                            } ?>
                                            <a href="<?= $back_url; ?>" class="btn m-btn--pill btn-secondary btn-lg m-btn m-btn--custom m-btn--label-accent">
                                                Cancel
                                            </a>

                                            <a href="" onclick="return confirm('Are you sure want to clear form?')" class="btn float-right m-btn--pill btn-dark btn-lg m-btn m-btn--custom m-btn--label-accent">
                                                Clear
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Question info view model -->
<div class="modal fade" id="infoModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="padding:10px;">
                <h5 class="modal-title">
                    Question Info
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="map-scheduleview">
                    <div class="infoModelData">
                        <div class="mb-3">
                            <p><strong>Question : </strong><span class="infoQuestion"></span></p>
                            <ul class="question-info">
                                <li><span class="infoText"></span></li>
                                <li><span class="infoText2"></span></li>
                                <li><span class="infoText3"></span></li>
                                <li><span class="infoText4"></span></li>
                                <li><span class="infoText5"></span></li>
                            </ul>
                        </div>
                        <div class="last_audit_data">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End info model -->

<div class="modal fade" id="multi_imageupload_limit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Multiple Image Upload
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="multi_imageupload_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<style>
    .ui-datepicker-calendar {
        display: none;
    }
    </style>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.css">
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.js"></script>


<!-- <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.1/jquery.js"></script>
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/jquery-ui.min.js"></script> -->
    <!-- <link rel="stylesheet" type="text/css" media="screen" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/themes/base/jquery-ui.css"> -->
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/jquery-ui.min.js"></script> -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> -->
<script type="text/javascript">
    var isDraftClicked = false;
    $('.DynamicSelect').select2({
        placeholder: "--- Select Value ---"
    });

    // @shraddha#06142024- date formate
    // **** month picker start ****
    $(document).on('change', '#monthInput', function() {
        var currentValue = $("#monthInput").val();
        console.log('old val:- '+currentValue);
        var formattedValue = currentValue.split('-').reverse().join('/');
        console.log('New val:-'+ formattedValue);
        $(this).attr('required',false); //#M01@maulik@01072024 - remove proxydate field as required
        // $("#monthInput").val(formattedValue);
    });

    // function formatMonth(monthValue) {
    //     // Assuming the format is YYYY-MM
    //     var parts = monthValue.split('-');
    //     var year = parts[0];
    //     var month = parts[1];
    //     // Example of formatting: MM/YYYY
    //     return month + '/' + year;
    // }
    // **** month picker end ****
    
    // ****  Datepicker ****
    // $('#monthInput').on('change', function(){
    //     var formattedValue = formatMonth($(this).val());
    //     // Set the formatted value back to the input
    //     alert(formattedValue);
    //     $("#monthInput").val(formattedValue);
    // });
    

    // $(document).on('focus', '#monthInput', function() {
    //     $(this).datepicker({
    //         // todayHighlight: true,
    //         changeMonth: true,
    //         changeYear: true,
    //         showButtonPanel: true,
    //         format: 'mm-yyyy',
    //         autoclose: true,
    //         onClose: function(dateText, inst) { 
    //             $(this).datepicker('setDate', new Date(inst.selectedYear, inst.selectedMonth, 1));
    //         }
    //     })
    // });
    // ****  Datepicker End (shraddha code) ****  
    //End shraddha code  

    $(document).on('focus', '.m_datepicker_date_targetdate', function() {
        $(this).datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose: true
        })
    });

    var sliderInteracted = {};
    //Loop of each slider to get its min max and step value and bind individually
    $(".ex5").each(function() {
        var sliderInput = $(this);
        var min = parseFloat(sliderInput.attr("data-slider-min"));
        var max = parseFloat(sliderInput.attr("data-slider-max"));
        var step = parseFloat(sliderInput.attr("data-slider-step"));
        var sliderValue = parseFloat(sliderInput.attr("data-slider-value"));
        sliderInput.slider({
            min: min,
            max: max,
            step: step,
            value: sliderValue
        });
        // Track interaction for each slider

        var sliderId = $(this).attr("id");
        sliderInteracted[sliderId] = false;

        if(sliderValue) //@mitesh@26072024 - if came from save as draft and if slider value already exist then mark it as interacted
        {
            sliderInteracted[sliderId] = true;
        }

        $(this).on("slide", function() {
            sliderInteracted[sliderId] = true;
        });
        $(this).on("slideStart", function() {
            sliderInteracted[sliderId] = true;
        });
    });

    var is_min_max_sku = <?= $other_data->is_min_max_sku ?>;
    var is_min_max_avg = <?= $other_data->is_min_max_avg ?>;

    $("#fvfAuditForm").on("submit", function(event) {
        var allSlidersInteracted = true;
        for (var sliderId in sliderInteracted) {
            var id_v = sliderId.replace(/vrange_slider/g, '');
            if (!sliderInteracted.hasOwnProperty(sliderId)) {
                continue;
            }
            if (!sliderInteracted[sliderId]) {
                let is_question_terminate = $("#vrange_slider" + id_v).closest('.audit-question-div').attr('class')
                    .includes('disabledbutton');
                if (is_question_terminate) {
                    //@kiran@080124-No need to check required if question-level terminate applied
                    allSlidersInteracted = true;
                    $("#slider-error" + id_v).hide();
                } else {
                    $("#slider-error" + id_v).show();
                    allSlidersInteracted = false;
                }
            } else {
                $("#slider-error" + id_v).hide();

            }
        }
        if (is_min_max_sku == 1 && is_min_max_avg == 1) {
            var sku_value = $('.isSkuValidation option:selected').val();
            if (sku_value == '') {
                event.preventDefault();
                console.log("min max condition doesnot match");
                return false;
            }
            var sku_data = $('.isSkuValidation option:selected').attr('jsonobject');
            if (sku_data == undefined) {
                sku_data = '{"sku_min_range" : 0,"sku_max_range" : 0}';
            }
            var sku_data = JSON.parse(sku_data);
            var minSku = parseInt(sku_data.sku_min_range);
            var maxSku = parseInt(sku_data.sku_max_range);
            var minAnsVal = parseInt($('#minValue').html());
            var maxAnsVal = parseInt($('#maxValue').html());
            if (minSku > minAnsVal || maxSku < maxAnsVal) {
                event.preventDefault();
                alert('Min/Max of sku are not in limit');
                // Show error message or perform required action
                console.log("min max condition doesnot match");
                return false;
            }
        }

        // for radio button
        var is_error = 0;
        <?php if (!empty($all_radio_button_id)) { ?>
            var all_radio_button_id = <?= json_encode($all_radio_button_id) ?>;
            var uniqueArray = [...new Set(all_radio_button_id)];
            var is_process_termination_val = $("#is_process_termination_val").val()
            var is_na = 0;
            if (is_process_termination_val != 1 && !isDraftClicked) {
                for (var i = 0; i < uniqueArray.length; i++) {
                    $('#radio-button-error' + uniqueArray[i]).hide();
                    is_na = $('#is_na_id' + uniqueArray[i]).val();
                    if (is_na == 0) {
                        var radioGroupChecked = $('.radioId' + uniqueArray[i] + ':checked').length > 0;
                        if (!radioGroupChecked) {
                            $('#radio-button-error' + uniqueArray[i]).show();
                            is_error = 1;
                            event.preventDefault();
                            // alert("Please select an option for radioId110519.");
                            // isValid = false;
                        }
                    }
                }
            }
        <?php } ?>

        if (!allSlidersInteracted) {

            let isDraftButtonClicked = $("input[name=is_draft]").val();
            if(isDraftButtonClicked){ //When save as draft clicked then dont check if all sliders are interected or not
                return true;
            }
            event.preventDefault();
            // alert('Please Fill all Questions')
            // Show error message or perform required action
            console.log("Please interact with all sliders");
            return false;
        } else {
            if ($("#fvfAuditForm").valid() && is_error == 0) {
                // Disable the submit button
                var submitBtn = $('#submitBtn');
                // var duration = 10; // Duration in seconds

                submitBtn.prop('disabled', true);
                $("#draftBtn").prop('disabled', true);

                //history.replaceState(null,null,"<?= site_url() ?>admin/web/formviaform/main/formaudit/success?is_open_url=1");
                // startTimer(duration, submitBtn);
            }
        }
        
    });


    // function startTimer(duration, submitBtn) {
    //   var timer = duration;
    //   var minutes, seconds;

    //   var intervalId = setInterval(function() {
    //     minutes = parseInt(timer / 60, 10);
    //     seconds = parseInt(timer % 60, 10);

    //     minutes = minutes < 10 ? "0" + minutes : minutes;
    //     seconds = seconds < 10 ? "0" + seconds : seconds;

    //     submitBtn.text(minutes + ":" + seconds);

    //     if (--timer < 0) {
    //       clearInterval(intervalId);
    //       submitBtn.prop('disabled', false);
    //       submitBtn.text('Submit');
    //     }
    //   }, 1000);
    // }
    $(document).on('focus', '.m_datetimepicker_time', function() {
        $(this).timepicker({
            showMeridian: false,
            minuteStep: 1,
            todayHighlight: true,
            secondStep: 1, //@kiran@31052024
            showSeconds: true, //@kiran@31052024
            autoclose: true
        })
    });
    $(document).on('focus', '.m_datetimepicker_datetime', function() {
        $(this).datetimepicker({
            todayHighlight: true,
            autoclose: true,
            format: 'yyyy-mm-dd hh:ii:ss', //@kiran@31052024
        })
    });
    $(document).on('focus', '.m_datetimepicker_date', function() {
        $(this).datepicker({
            todayHighlight: true,
            autoclose: true
        })
    });
</script>

<script type="text/javascript">
    function checkboxchecked(thisa, id) {
        var id1 = ".checkboxquestion" + id;
        var data = $(thisa).parents('.question-ans-options').find(id1 + ':checked').map(function() {
            return this.value;
        }).get().join(',');
        getOptionId(thisa, id, 'checked', 'idname');
        //vipin@10Jan2023
        var remarkcheck = false;
        remarkcheck = $(thisa).parents('.question-ans-options').find(id1 + ':checked').toArray().some(function(checkbox) {
            return $(checkbox).attr("remarkcheck") == 1;
        });
        var remarkdiv = $(thisa).parent().find('#AnswerRemarkDiv' + id).find('textarea');
        if (remarkcheck) {
            $(thisa).parent().parent().find('.AnswerRemarkAdd' + id).addClass('active-icon');
            $(thisa).parent().parent().find('#AnswerRemarkDiv' + id).css('display', 'block');
            $(thisa).parent().parent().find('.AnswerRemarkAdd' + id).attr('onclick', "return answerRemarkClicked(this,'" +
                id + "',false)");
            remarkdiv.attr('required', true);
        } else {
            $(thisa).parent().parent().find('.AnswerRemarkAdd' + id).removeClass('active-icon');
            $(thisa).parent().parent().find('#AnswerRemarkDiv' + id).css('display', 'none');
            $(thisa).parent().parent().find('.AnswerRemarkAdd' + id).attr('onclick', "return answerRemarkClicked(this,'" +
                id + "',true)");
            remarkdiv.val('');
            remarkdiv.removeAttr('required');
        }
        //end

        $(thisa).parents('.question-ans-options').find(".checkboxquestionvalue" + id).val("");
        $(thisa).parents('.question-ans-options').find(".checkboxquestionvalue" + id).val(data);


    }

    function checkboxcheckedoptionquestion(thisa, id) {
        var id1 = ".checkboxquestionopquestion" + id;
        var data = $(thisa).parents('.question-ans-options').find(id1 + ':checked').map(function() {
            return this.value;
        }).get().join(',');
        $(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn" + id).val("");
        $(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn" + id).val(data);
    }
</script>
<script type="text/javascript">
    // function readImageUploadQues(input, id, multi_imageupload_limit) {
    // 	if (multi_imageupload_limit > 0 && input.files && input.files[0]) {
    // 		for (let i = 0; i < input.files.length; i++) { //for multiimage #vipin@24Apr2024
    // 			// console.log(input.files[i])

    // 			var reader = new FileReader();
    // 			reader.onload = function(e) {
    // 				$(input).closest('div').find('#imagepreview' + id)
    // 					.attr('src', e.target.result)
    // 					.width(100)
    // 					.height(100);
    // 			};
    // 			reader.readAsDataURL(input.files[i]);

    // 			// Add condition to check multiple upload image limit
    // 			var totalUploadedImages = $('#imagepreview' + id).closest('.multiImageClone' + id).find('.imagepreviewdiv' + id + ' img').length;
    // 			var totalNewImages = input.files.length;

    // 			if (totalUploadedImages + totalNewImages > multi_imageupload_limit) {
    // 				alert('You can upload a minimum of 1 and maximum of ' + multi_imageupload_limit + ' images.');
    // 				return false;
    // 			}
    // 			uploadAnswerImage(input, input.files[i], id, i);
    // 		}
    // 	}
    // 	return true;
    // }
    // @Maulik 30-04-2024 set max upload limit 
    function readImageUploadQues(input, id, multi_imageupload_limit) {
        var totalSelectedImages = input.files.length;
        var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;

        // @Maulik @24-05-2024 Check for image file types and total selected images
        if (allowedExtensions) {
            for (let i = 0; i < totalSelectedImages; i++) {
                if (!allowedExtensions.exec(input.files[i].name)) {
                    $('#multi_imageupload_limit').modal('toggle');
                    $('.multi_imageupload_div').html(
                        `<h4><strong>Note : </strong>Only image files are allowed to be upload</h4>`);
                    $(input).val('');
                    $(input).closest('div').find("#audit_temp_image_id" + id).val('');
                    $(input).closest('div').find("#audit_temp_image_file_id" + id).val('');

                    // Add custom validation attribute
                    $(input).attr('required', 'true');
                    return false;
                }
            }
        }
        // end


        if (typeof multi_imageupload_limit != 'undefined' && multi_imageupload_limit > 0) {
            if (multi_imageupload_limit != totalSelectedImages) {
                $('#multi_imageupload_limit').modal('toggle');
                $('.multi_imageupload_div').html(
                    `<h4><strong>Note : </strong>${multi_imageupload_limit} images are required to be upload</h4>`);
                $(input).val('');
                $(input).closest('div').find("#audit_temp_image_id" + id).val('');
                $(input).closest('div').find("#audit_temp_image_file_id" + id).val('');

                // Add custom validation attribute
                $(input).attr('required', 'true');
                return false;
            }
        }

        // @Maulik @24-05-2024 add some delay in uploading each images to process it better way
        for (let i = 0; i < totalSelectedImages; i++) {
            (function(index) {
                setTimeout(function() {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $(input).closest('div').find('#imagepreview' + id)
                            .attr('src', e.target.result)
                            .width(100)
                            .height(100);
                    };
                    reader.readAsDataURL(input.files[index]);
                    uploadAnswerImage(input, input.files[index], id, index);
                }, index * 100); // 100ms delay between each image upload
            })(i);
        }
        $('#imagepreview' + id).css("display", "block"); // @maulik@04-06-2024 show image preview when upload from file control after unselect NA

        // for (let i = 0; i < totalSelectedImages; i++) {
        //     var reader = new FileReader();
        //     reader.onload = function(e) {
        //         $(input).closest('div').find('#imagepreview' + id)
        //             .attr('src', e.target.result)
        //             .width(100)
        //             .height(100);
        //     };
        //     reader.readAsDataURL(input.files[i]);
        //     uploadAnswerImage(input, input.files[i], id, i);
        // }
    }

    function uploadAnswerImage(thisa, file, id, index) {
        var data = new FormData();
        data.append('answer_image', $(thisa).closest('div').find("#answer_file" + id).get(0).files[index]);
        data.append('csrf_token', $("#csrf_token_id").val());
        uploadImageAjax(thisa, data, id, index);
    }

    function uploadImageAjax(thisa, data, id, index) {
        $.ajax({
            url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            success: function(res) {

                var data = JSON.parse(res);
                var image_name_div = $(thisa).parent('div').parent('div').find("#audit_temp_image_id" + id);
                var image_file_name_div = $(thisa).parent('div').parent('div').find(
                    "#audit_temp_image_file_id" + id).val();

                //Save as draft images already loaded if form was previously, Now in case if user upload new images then
                //following code will remove draft images store in DOM hidden variable
                // if ($(".draft_saved_images_" + id).length) {
                //     $(".draft_saved_images_" + id).remove()
                // }

                var old_names = image_name_div.val();
                if (index == 0 &&
                    old_names
                ) { //for multiimage #vipin@24Apr2024 //@kiran@29042024-hide question image upload error resolved added old_names in condition
                    console.log(old_names);
                    list = old_names.split(',');
                    image_file_name_div_array = image_file_name_div.split(',');

                    list = list.filter(function(value) {
                        return !image_file_name_div_array.includes(value);
                    });
                    // list.splice(list.indexOf(image_file_name_div), 1);
                    old_names = list.join(',');
                }
                if (data.audit_temp_image != '' && data.audit_temp_image != undefined) {
                    $("#csrf_token_id").val(data.csrf_token);
                    // concat image of camera uploaded. #vipin@15may2023
                    var new_names = old_names != '' ? old_names + "," + data.audit_temp_image : data
                        .audit_temp_image;
                    image_name_div.val(new_names);


                    $(thisa).closest('div').find("#audit_temp_image_id" + id).val(new_names);
                    if (index == 0) { //for multiimage #vipin@24Apr2024
                        image_file_name_div_new = data.audit_temp_image;
                        $(thisa).closest('div').find("#audit_temp_image_file_id" + id).val(data
                            .audit_temp_image);
                    } else {
                        image_file_name_div_new = image_file_name_div + ',' + data.audit_temp_image;
                        $(thisa).closest('div').find("#audit_temp_image_file_id" + id).val(
                            image_file_name_div_new);
                    }
                    console.log('image_file_name_div_new', image_file_name_div_new)
                    var inputElement = document.querySelector('#answer_file' + id);
                    if (inputElement && inputElement.hasAttribute('required')) {
                        inputElement.setAttribute('data-custom-validation11', 'true');
                        inputElement.removeAttribute('required');
                    }
                } else {
                    alert('Something is wrong!!!');
                    // var image_file_name_div = $('.cameraDiv'+id).parent('div').find("#audit_temp_image_file_id"+id).val();
                    $(thisa).closest('div').find("#audit_temp_image_file_id" + id).val('');
                    image_file_name_div_array = image_file_name_div.split(',');

                    list = list.filter(function(value) {
                        return !image_file_name_div_array.includes(value);
                    });
                    old_names_err = list.join(',');
                    $(thisa).closest('div').find("#audit_temp_image_id" + id).val(old_names_err);
                    // $(thisa).closest('div').find("#answer_file"+id).prop('required',true);
                    $(thisa).closest('div').find("#answer_file" + id).val('');
                    if (old_names == undefined || old_names == '') {
                        var inputElement = document.querySelector('#answer_file' + id);
                        if (inputElement && inputElement.hasAttribute('data-custom-validation11')) {
                            inputElement.setAttribute('required', 'true');
                            inputElement.removeAttribute('data-custom-validation11');
                        }
                        // $(thisa).closest('div').find("#answer_file"+id).removeAttr("data-custom-validation11");
                        // $(thisa).closest('div').find("#answer_file"+id).attr("required", "true");;
                    }
                }
            }
        });
    }

    // function readEnableAttachmentFileUploadQues(input, id) {
    //     console.log(input)
    //     if (input.files && input.files[0]) {
    //         uploadEnableAttachmentAnswer(input, input.files[0], id);
    //     }
    // }
    // @Maulik@26062024 add checks for prevent image files and size more then 10 mb
    function readEnableAttachmentFileUploadQues(input, id) {
        // File type restrictions (no image files allowed)
        const disallowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml'];

        // Max file size in bytes (10 MB)
        const maxSize = 10 * 1024 * 1024; // 10 MB in bytes

        if (input.files && input.files[0]) {
            const file = input.files[0];

            // Check if file type is disallowed (image types)
            if (disallowedTypes.includes(file.type)) {
                $('#multi_imageupload_limit').modal('toggle');
                    $('.multi_imageupload_div').html(
                        `<h4><strong>Note : </strong>Image files are not allowed. Please upload a different file type.</h4>`);
                input.value = '';
                return;
            }

            // Check file size
            if (file.size > maxSize) {
                // File size exceeds 10 MB, show popup
                $('#multi_imageupload_limit').modal('toggle');
                    $('.multi_imageupload_div').html(
                        `<h4><strong>Note : </strong>File size exceeds 10 MB. Please upload a smaller file.</h4>`);
                input.value = '';
                return;
            }

            // If passes all checks, proceed with uploading or processing
            uploadEnableAttachmentAnswer(input, file, id);
        }
    }
    function uploadEnableAttachmentAnswer(thisa, file, id) {
        var data = new FormData();
        data.append('answer_image', $(thisa).closest('div').find("#answer_image" + id).get(0).files[0]);
        data.append('csrf_token', $("#csrf_token_id").val());
        $.ajax({
            url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            success: function(res) {
                var data = JSON.parse(res);
                $("#csrf_token_id").val(data.csrf_token);
                $(thisa).closest('div').find("#audit_temp_file_id" + id).val(data.audit_temp_image);
            }
        });
    }

    function readFileUploadQues(input, id) {
        console.log(input)
        if (input.files && input.files[0]) {
            uploadAnswerAttachment(input, input.files[0], id);
        }
    }

    function uploadAnswerAttachment(thisa, file, id) {
        var data = new FormData();
        data.append('answer_attachment', $(thisa).closest('div').find("#answer_attachment_file" + id).get(0).files[0]);
        data.append('csrf_token', $("#csrf_token_id").val());
        $.ajax({
            url: site_url + "admin/web/formviaform/tempfile/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            success: function(res) {
                var data = JSON.parse(res);
                $("#csrf_token_id").val(data.csrf_token);
                $(thisa).closest('div').find("#audit_temp_file_id" + id).val(data.audit_temp_file);
            }
        });
    }
</script>
<script type="text/javascript">
    var totalScoreAr = [];
    var totalScoreGivenAr = [];
</script>

<script type="text/javascript">
    function getOptionId(thiselement, question_id, type, attrName = 'idname',cloneId='') {
        var selected_option_id = '';
        var selected_radiovalue = '';
        var selected_option_jsonobject = ''; // Initialize selected_option_jsonobject

        if (type == 'selected') {
            selected_option_id = $(thiselement).find('option:selected').attr(attrName);
            selected_option_jsonobject = $(thiselement).find('option:selected').attr('jsonobject');
            $('#fvf_main_field_option_jsonobject' + question_id).val(selected_option_jsonobject);
            var selectedOption = $(thiselement).find("option:selected");
            if (selected_option_jsonobject != undefined) {
                var jsonValue = selected_option_jsonobject;
                var jsonObject = JSON.parse(jsonValue);
                console.log(jsonObject);
                if (jsonObject.enable_color_code_flag == "1") {
                    if($(thiselement).data('select2')) //if select2 is applied then below condition will execute @mitesh@saveasdraft@19072024
                    {
                        $(thiselement).next().find('.select2-selection__rendered').css({
                            "background-color": jsonObject.is_color_flag,
                            "color": "white"
                        });
                    }
                    else
                    {
                        $(thiselement).css({
                            "background-color": jsonObject.is_color_flag,
                            "color": "white"
                        });
                    }
                } else {
                    if($(thiselement).data('select2')) //if select2 is applied then below condition will execute @mitesh@saveasdraft@19072024
                    {
                        $(thiselement).next().find('.select2-selection__rendered').css({
                            "background-color": '',
                            "color": "#3f4047"
                        });
                    }
                    else
                    {
                        $(thiselement).css({
                            "background-color": jsonObject.is_color_flag,
                            "color": "white"
                        });
                    }
                }
                hideShowTaskResponsibility(question_id,jsonObject,cloneId);//@miteesh@saveasdraft@18072024
            }

        }

        if (type == 'checked') {
            selected_option_id = $(thiselement).parent().parent().find('input:checked').map(function() {
                return $(this).attr(attrName);
            }).get().join(',');

            selected_radiovalue = $(thiselement).parent().parent().find('input:checked').map(function() {
                return $(this).attr('radiovalue');
            }).get().join(',');
        }

        //$('#fvf_main_field_option_id' + question_id).val(selected_option_id);
        //$('#fvf_main_field_option_value' + question_id).val(selected_radiovalue);
        //@kiran@14062024 - Commented out the above two lines and added the below two lines to resolve the issue where option_id is not properly passed in the case of a repeat section."
        $(thiselement).closest('.sectionQuestions').find('#fvf_main_field_option_id' + question_id).val(selected_option_id);
        $(thiselement).closest('.sectionQuestions').find('#fvf_main_field_option_value' + question_id).val(selected_option_id);
        //End@kiran@14062024
        
    }

    function hideShowTaskResponsibility(question_id,jsonObject,cloneId='')  //@miteesh@saveasdraft@18072024
    {
        if(cloneId >= 0) //To hide show task responsibility and remark based on selected option @mitesh@16072024
        {
            let ncMarkkDivSelector = "NCmarkedDiv"+question_id;
            let answerRemarkDivSelector = "AnswerRemarkDiv"+question_id;
            $("div[data-id="+ncMarkkDivSelector+"][clone_id="+cloneId+"] .action-workflow-div").hide();
            $("div[data-id="+ncMarkkDivSelector+"][clone_id="+cloneId+"] .action-div-normal .targetdate-div").hide();
            if(jsonObject.is_notok_flag == 1) {
                //alert("Not ok show");
                $("div[data-id="+ncMarkkDivSelector+"][clone_id="+cloneId+"]").show();
            } else {
                //alert("Not ok hide");
                $("div[data-id="+ncMarkkDivSelector+"][clone_id="+cloneId+"]").hide();
            }

            if(jsonObject.is_option_remark_required == 1) {
                // alert("remark show");
                $("div[data-id="+answerRemarkDivSelector+"][clone_id="+cloneId+"]").show();
            } else {
                // alert("remark hide");
                $("div[data-id="+answerRemarkDivSelector+"][clone_id="+cloneId+"]").hide();
            }
        }
    }
</script>

<script type="text/javascript">
    var numberid = <?= $question_count ?>;

    function createDrillDownOptions(data)
    {
        let optionHtml = "<option data-optionid='' value='' selected>--- Select Answer ---</option>";
        data.forEach((value, key) => {
            optionHtml+="<option data-optionid='"+value.fvf_main_field_option_id+"' value='"+value.fvf_main_field_option_name+"'>"+value.fvf_main_field_option_name+"</option>";
        });

        return optionHtml;
    }
    
    function getDrillDownSelect(callFrom,question_id,question_type,thiselement=null,cloneId="0")
    {
        var drillDownSelector;
        if(cloneId >= 0)
        {
            drillDownSelector = $(`.drillDown-select[clone_id=${cloneId}]`);
        } 
        else
        {
            drillDownSelector = $(".drillDown-select:not([clone_id]");
        }

        if(drillDownSelector.length)
        {
            drillDownSelector.each(function() {
                var selectedDrillDown = $(this);
                var selectedValue = "";
                var selectedOptionId = "";
                var selectedQuestionType = "";
                var inputSelector = "";
                var selectedSectionCloneId = "";

                if(question_type == 'dropdown')
                {
                    inputSelector = "dropdownAnswertype"+question_id+"_"+cloneId;
                    if(thiselement)
                    {
                        selectedValue = $(thiselement).val();
                        selectedOptionId = $(thiselement).find("option:selected").data('optionid');
                        selectedSectionCloneId = thiselement.getAttribute('data-sectionkey');
                    }
                    else
                    {
                        selectedQuestionType = cloneId ? $(`select[data-clone_id="${inputSelector}"]`) : $("#dropdownAnswertype"+question_id+"_"+cloneId);
                        selectedValue = (selectedQuestionType).val();
                        selectedOptionId = (selectedQuestionType).find("option:selected").data("optionid");
                        selectedSectionCloneId = selectedQuestionType.attr('data-sectionkey');
                    }
                }
                else if(question_type == 'api')
                {
                    inputSelector = "apiAnswertype"+question_id+"_"+cloneId;
                    selectedQuestionType = cloneId ? $(`select[data-clone_id="${inputSelector}"]`) : $("#apiAnswertype"+question_id);
                    selectedValue = $(selectedQuestionType).val();
                    selectedOptionId = $(selectedQuestionType).find("option:selected").data("optionid");
                }
                else if(question_type == 'radio' && thiselement)
                {
                    inputSelector = "radioAnswertype"+question_id+"_"+cloneId;
                    selectedQuestionType = cloneId ? $(`input[data-clone_id="${inputSelector}"]`) : thiselement;
                    selectedValue = thiselement.value;
                    selectedOptionId = thiselement.getAttribute('data-optionid');
                }
                
                if((question_id == $(this).data('drilldownqueid')) && selectedValue)
                {
                    let infraQuestions = {};
                    $(".infra_question").each(function(){
                        //console.log("Name = "+$(this).attr("name"));
                        if ($(this).is("input, textarea, select")) {
                            infraQuestions[$(this).attr("name")] = $(this).val()
                            //console.log("Value = "+$(this).val());
                        }
                    });

                    $.ajax({
                        url: $(this).data("drilldown_api"),
                        type: "POST",
                        data: {
                            answer: selectedValue,
                            option_id: selectedOptionId,
                            user_id: "<?=$user_id?>",
                            infra_data: JSON.stringify(infraQuestions)
                        },
                        success: function(res) {
                            if(res.status == 'success')
                            {
                                var options = createDrillDownOptions(res.data.records);    
                                selectedDrillDown.html(options);
                                selectedDrillDown.val(selectedDrillDown.data("drilldownanswer")).trigger("change");
                            }
                            else
                            {
                                var options = createDrillDownOptions([]);                            
                                selectedDrillDown.html(options);
                            }
                        },
                        error: function(){
                            var options = createDrillDownOptions([]);                            
                            selectedDrillDown.html(options);
                        }
                    });
                }
                else if(question_id == $(this).data('drilldownqueid') && !$(selectedQuestionType).val())
                {
                    var options = createDrillDownOptions([]);                            
                    selectedDrillDown.html(options);

                    /*@mitesh@28062024 - When there is no value found (Case like :: Cleared the input or NA )
                                         then related question's value should be updated by below lines

                                         ex : country - state - city
                                         if country selected then based on it state selected 
                                         and based on it city selected, but if i click on NA (Insicde country question) 
                                         then state and city dropdown values should be emptied 
                    */

                    var drillDownQuestionID = selectedDrillDown.data('question-id');
                    clearRelatedDrillDownOptions(drillDownQuestionID);
                }
            });
        }
    }

    function clearRelatedDrillDownOptions(drillDownQuestionID) //@mitesh@28062024
    {
        //alert("FN Call = "+drillDownQuestionID);
        $("[data-drilldownqueid="+drillDownQuestionID+"]").each(function(){
            $(this).html(createDrillDownOptions([]));
            if($(this).data('question-id'))
            {
                /*
                Make recursive call to get chained drilldown question and clear its value
                */
                clearRelatedDrillDownOptions($(this).data('question-id'));
            }
        });
    }

    function drpdownOptionSelected(thiselement, question_id, id = '',isAnswerRemarkRequired='',remakrValue='',callFrom="") {
        var cloneId = $(thiselement).attr("clone_id");
        var uniqueSectionCount = $(thiselement).attr("data-uniquesectioncount");
        cloneId = cloneId?cloneId:0;
        //getDrillDownSelect("1",question_id,'dropdown',thiselement,cloneId);

        //@mitesh@02072024-get hidden question=>if selected option has value is_parent_question == 1 then call api to get hidden question
        var isParentQuestion = $(thiselement).find('option:selected').data('is-parent-question');
        var fvfAnswerId = $(thiselement).find('option:selected').data('fvf-answer-id');
        var selectedOptionId = $(thiselement).find('option:selected').data('optionid');
        var sectionId = $(thiselement).data('section-id');
        getHiddenQuestions(isParentQuestion,question_id,selectedOptionId,sectionId,fvfAnswerId,cloneId,uniqueSectionCount);
        //@end@mitesh@02072024-get hidden question

        //@kiran@25082023-NC-remove-answer-change
        var thisnc = $(thiselement).parent().find('.NCMarked' + question_id+"[clone_id='"+cloneId+"']");
        //console.log('find NCMarked:' + thisnc);
        var nc_value = $(thiselement).parent().find('[data-id="is_nc_marked_id' + question_id+'"][clone_id="'+cloneId+'"]').val();
        //var nc_value = $(thiselement).parent().find('#is_nc_marked_id' + question_id).val();
        var is_not_ok_flag = $(thiselement).find('option:selected', "#dropdownAnswertype" + question_id+"_"+cloneId).attr("rel");

        if ((nc_value == 1 || is_not_ok_flag == 1) && callFrom == "") {
            let setNCbuttonActive = is_not_ok_flag==1?true:false;
            markAsNCchecked(thisnc, question_id,cloneId,false,"B",setNCbuttonActive);
        }
        //End

        fetchApiDataHideQuestion(thiselement, question_id,cloneId); // auto fill answer
        getOptionId(thiselement, question_id, 'selected', 'idname',cloneId);

        /* 
        //Hide question--Old code to hide show hidden question commented @mitesh@02072024
        var selected_option_id = $(thiselement).find('option:selected', "#dropdownAnswertype" + question_id).attr("idname");
        if (selected_option_id) {
            $(thiselement).parent().parent().find(".hide-questions-div" + question_id).hide();
            $(thiselement).parent().parent().find('.hide-questions-div' + question_id + ' *').prop('disabled', true);
            $(thiselement).parent().parent().find("#hidequestiondiv" + selected_option_id).show();
            $(thiselement).parent().parent().find('#hidequestiondiv' + selected_option_id + ' *').prop('disabled', false);
        }
        //end hide question
        
        */

        /* Option remark check */
        var option_data_json = $(thiselement).find('option:selected', "#dropdownAnswertype" + question_id+"_"+cloneId).attr(
            'jsonobject');
        if (option_data_json == undefined) {
            option_data_json = '{}';
        }
        var option_data_json = JSON.parse(option_data_json);
        var select_element = $(thiselement).closest(".question-ans-options");
        var remarkcheck = option_data_json.is_option_remark_required;
        var is_process_termination = option_data_json.is_process_termination;
        var remarkdiv = select_element.find('#AnswerRemarkDiv' + question_id).find('textarea');
        if (is_process_termination == 1) {
            for (var i = id; i <= numberid; i++) {
                $("#is_process_termination" + i).find("[required]").each(function() {
                    $(this).removeAttr("required"); // remove the 'required' attribute
                    $(this).attr("data-custom-validation", "true"); // add a custom validation attribute
                });
                // $("#is_process_termination"+i).find("[required]").prop("required", false) ;
                $("#is_process_termination" + i).addClass("disabledbutton");
                $("#is_process_termination_val").val(1);
            }
        } else {
            for (var i = id; i <= numberid; i++) {
                $("#is_process_termination" + i).find("[data-custom-validation]").each(function() {
                    $(this).removeAttr("data-custom-validation"); // remove the  custom validation attribute
                    $(this).attr("required", "true"); // add 'required' attribute
                });
                // $("#is_process_termination"+i).find("[required]").prop("required", true) ;
                $("#is_process_termination" + i).removeClass("disabledbutton");
                $("#is_process_termination_val").val(0);
            }
        }

        if (remarkcheck == 1) {
            //vipin@10Jan2023
            $(thiselement).parent().parent().find('.AnswerRemarkAdd' + question_id).addClass('active-icon');
            $(thiselement).parent().parent().find('#AnswerRemarkDiv' + question_id).css('display', 'block');
            $(thiselement).parent().parent().find('.AnswerRemarkAdd' + question_id).attr('onclick',
                "return answerRemarkClicked(this,'" + question_id + "',false)");
            //end
            remarkdiv.attr('required', true);
        } else {
            //vipin@10Jan2023
            $(thiselement).parent().parent().find('.AnswerRemarkAdd' + question_id).removeClass('active-icon');
            $(thiselement).parent().parent().find('#AnswerRemarkDiv' + question_id).css('display', 'none');
            $(thiselement).parent().parent().find('.AnswerRemarkAdd' + question_id).attr('onclick',
                "return answerRemarkClicked(this,'" + question_id + "',true)");
            remarkdiv.val(remakrValue);
            //end
            remarkdiv.removeAttr('required');

        }
        /* end */

        var workflow_type = $(thiselement).find("#dropdownAnswertype" + question_id+"_"+cloneId).attr("rel");
        if (workflow_type == 4) {
            //workflowTypeOptionLevel(thiselement,question_id);
        }
        // @Maulik 24-04-2024 calculate total score when selecting option from dropdown
        let max_number = parseFloat($(thiselement).attr("maxqnum"));
        let scoreradio_value = parseFloat($(thiselement).find('option:selected').attr("dropdownvalue"));
        scoreradio_value = !isNaN(scoreradio_value) ? scoreradio_value : 0;
        if (!isNaN(max_number) && !isNaN(scoreradio_value) && max_number > 0) {
            totalScoreGivenAr[question_id] = scoreradio_value;
            totalScoreAr[question_id] = max_number;
            calculateTotalScoreValue();
        }
    }

    function getHiddenQuestions(isParentQuestion,question_id,selected_option_id,section_id,fvfAnswerId='',cloneId=null,uniqueSectionCount=null)
    {
        var hiddenQuestionSelector = $(`.hidden-question-list-${question_id}`);
        if(cloneId >= 0)
        {
            hiddenQuestionSelector = $(`.hidden-question-list-${question_id}[clone_id=${cloneId}]`);
        }

        hiddenQuestionSelector.html("");//Empty the html first
        
        if(isParentQuestion && selected_option_id)
        {
            $.ajax({
                url: site_url + `admin/web/formviaform/main/get-hidden-question`,
                type: "POST",
                dataType: 'JSON',
                data: {
                    clone_id:cloneId?cloneId:0,
                    uniqueSectionCount:uniqueSectionCount?uniqueSectionCount:0,
                    section_id: section_id,
                    question_id: question_id,
                    selected_option_id: selected_option_id,
                    fvf_main_ans_id: fvfAnswerId,
                },
                success: function(res) {
                    if(res.status)
                    {
                        hiddenQuestionSelector.html(res.view);
                    }
                    else
                    {
                        hiddenQuestionSelector.html("");
                    }
                },
                error:function(jqXHR, exception){
                    hiddenQuestionSelector.html("");

                    console.log("Error while fetching hidden question data");
                    console.log(jqXHR);
                }
            });
        }
    }

    //@mitesh@19062024 - Drilldown selected event
    function drillDownOptionSelectedFn(thiselement, question_id){
        var cloneId = $(thiselement).attr("clone_id");
        cloneId = cloneId?cloneId:0;
        getDrillDownSelect("2",question_id,'dropdown',thiselement,cloneId);
        //@kiran@19062024 - Store option ID for api answer
        selected_option_id = $(thiselement).find('option:selected').attr('data-optionid');
        $(thiselement).closest('.sectionQuestions').find('#fvf_main_field_option_id' + question_id).val(selected_option_id);
        //End
    }

    /*function markAsNCchecked(thiselement,question_id){
    	
    	var select_element = $(thiselement).parent().parent();

    	var nc_value = select_element.find('#is_nc_marked_id'+question_id).val();
    	var workflow_type = $(thiselement).attr("rel");

    	var is_target_date = $(thiselement).attr('checktarget');

    	if(nc_value !=0){
    		select_element.find("#NCmarkedDiv"+question_id).hide();
    		select_element.find('#is_nc_marked_id'+question_id).val(0);
    		select_element.find(".NCMarked"+question_id).removeClass("active-icon");
    		return;
    	}

    	select_element.find('#is_nc_marked_id'+question_id).val(1);
    	select_element.find(".NCMarked"+question_id).addClass("active-icon");

    	if(!workflow_type || workflow_type==0){
    		select_element.find("#NCmarkedDiv"+question_id).show();
    		if(is_target_date == 1){
    			select_element.find("#target_date_div"+question_id).show();
    		}else{
    			select_element.find("#target_date_div"+question_id).hide();
    		}
    		select_element.find("#task_res_div"+question_id).show();
    		return;
    	}

    	//Workflow Logic

    	if(workflow_type == 1){//Checksheet (Form) Level Workflow 
    		select_element.find("#NCmarkedDiv"+question_id).show();
    		select_element.find("#task_res_divworkflow"+question_id).show();
    		//select_element.find("#target_date_div"+question_id).show();
    		if(is_target_date == 1){
    			select_element.find("#target_date_div"+question_id).show();
    		}else{
    			select_element.find("#target_date_div"+question_id).hide();
    		}
    		return;
    	}

    	if(workflow_type == 2){//Question Level Workflow 
    		select_element.find("#NCmarkedDiv"+question_id).show();
    		select_element.find("#task_res_divworkflow"+question_id).show();
    		if(is_target_date == 1){
    			select_element.find("#target_date_divworkflow"+question_id).show();
    		}else{
    			select_element.find("#target_date_divworkflow"+question_id).hide();
    		}
    		return;
    	}

    	if(workflow_type == 3){//Question volunteer Level Workflow 
    		select_element.find("#NCmarkedDiv"+question_id).show();
    		select_element.find("#task_responsiblitylist_divworkflow"+question_id).show();
    		if(is_target_date == 1){
    			select_element.find("#target_date_divworkflow"+question_id).show();
    		}else{
    			select_element.find("#target_date_divworkflow"+question_id).hide();
    		}
    		return;
    	}

    	if(workflow_type == 4){	//Option level Level Workflow 
    		workflowTypeOptionLevel(thiselement,question_id);
    		return;
    	}
    }*/

    /*@kiran@11082023 - NEW-action-node-workflow */
    function markAsNCchecked(thiselement, question_id,cloneId='',taskResposiblityId=false,callFrom="",setNCbuttonActive=false) {
        //alert("CallFrom = "+callFrom);
        let qndiv = $(thiselement).closest('.question-ans-options');
        let ansopdiv = $(thiselement).closest('.answer-extra-options');
        if(!cloneId)
        {
            cloneId = thiselement?$(thiselement).attr('clone_id'):'0';   
        }
        
        let ncmarkedDiv = $(ansopdiv).find('#NCmarkedDiv' + question_id);        
        if(cloneId >= 0)
        {
            let ncDivSelector = "NCmarkedDiv" + question_id;
            ncmarkedDiv = $(ansopdiv).find('div[data-id='+ncDivSelector+'][clone_id='+cloneId+']');
        }

        let fvf_main_field_id = question_id;
        let fvf_main_form_id = form_id;
        let fvf_main_field_option_id = "";
        let answer = getAnswerValue(qndiv);

        //Set-color and nc-marked
        $(ansopdiv).find('.NCMarked' + question_id+'[clone_id="'+cloneId+'"]').toggleClass('active-icon');
        if(setNCbuttonActive) 
        {
            //In toggle code above - its creating issue while changing option frequently... 
            //so its managed by new param setNCbuttonActive it will be true when is_not_ok flag is 1. so in that case auto nc is enabled
            $(ansopdiv).find('.NCMarked' + question_id+'[clone_id="'+cloneId+'"]').addClass('active-icon');
        }
        let ncmarked_input = $(ansopdiv).find('.is_nc_marked_input[data-id="is_nc_marked_id'+question_id+'"][clone_id="'+cloneId+'"]');
        let ncmarked_value = ncmarked_input.val();
        if ($(ansopdiv).find('.NCMarked' + question_id+'[clone_id="'+cloneId+'"]').hasClass('active-icon')) {
            ncmarked_value = 1;
        } else {
            ncmarked_value = 0;
        }
        ncmarked_input.val(ncmarked_value);
        //ncmarkedDiv.show(); //commented by @mitesh@16072024
        if (ncmarked_value === 0) { //Not-marked
            $(ansopdiv).find('#workflow_userids' + question_id).val('');
            $(ansopdiv).find('#workflow_type' + question_id).val('');
            $(ansopdiv).find('#workflow_target_date' + question_id).val('');
            $(ansopdiv).find("#workflow_ncform_id" + question_id).val('');
            if(!taskResposiblityId)
            {
                ncmarkedDiv.hide();
            }
            return false;
        }
        else{
            ncmarkedDiv.show();
        }

        let firstSelect = qndiv.find('select:first');
        let selectedOption = firstSelect.find(":selected");
        if (selectedOption.attr('idname') !== undefined) {
            let option_id = selectedOption.attr('idname');
            fvf_main_field_option_id = option_id ? option_id : 0;
        }
        let requestData = {
            fvf_main_field_id: fvf_main_field_id,
            fvf_main_form_id: fvf_main_form_id,
            fvf_main_field_option_id: fvf_main_field_option_id,
            answer: answer
        };

        $(ncmarkedDiv).find('.action-workflow-div').hide();
        $(ncmarkedDiv).find('.action-div-normal').hide();

        $.ajax({
            url: site_url +
                'admin/form_via_form/webaudit/FormViaFormWebController/workflowCheckApi?is_open_url=<?= $is_open_url ?>',
            type: 'POST',
            data: requestData,
            dataType: 'json',
            success: function(response) {
                var is_target_date = $(thiselement).attr('checktarget');
                if (response) {

                    $(ncmarkedDiv).find('.action-workflow-div').show();
                    $(ncmarkedDiv).find('.action-div-normal').hide();

                    $(ansopdiv).find('#workflow_userids' + question_id).val(response.workflow_userids);
                    $(ansopdiv).find('#workflow_type' + question_id).val(response.workflow_type);
                    $(ansopdiv).find('#workflow_target_date' + question_id).val(response.workflow_target_date);
                    $(ansopdiv).find("#workflow_ncform_id" + question_id).val(response.workflow_ncform_id);

                    $(ncmarkedDiv).find('#workflow_userselection_div').hide();
                    // $(ncmarkedDiv).find('#workflow_targetselection_div').hide();
                    $(ncmarkedDiv).find('.wflow_target[clone_id="'+cloneId+'"]').hide();
                    $(ncmarkedDiv).find('#workflow_usernames_div').show();
                    $(ncmarkedDiv).find('.workflow_targetdate_div').show();

                    $(ncmarkedDiv).find('#workflow_usernames_div > span').html(response.workflow_user_names);
                    $(ncmarkedDiv).find('.workflow_targetdate_div > span').html(response.workflow_target_date);

                    if (response.is_user_dropdown == 1) {
                        $(ncmarkedDiv).find('#workflow_usernames_div').hide();
                        $(ncmarkedDiv).find('#workflow_userselection_div').show();
                        $('#workflow_userselection_div > select').find('option').remove();
                        $('#workflow_userselection_div > select').append($("<option></option>").attr("value",
                            '').text("---Select Option---"));
                        if (response.workflow_user_array) {
                            $.each(response.workflow_user_array, function(key, value) {
                                $('#workflow_userselection_div > select').append($("<option></option>")
                                    .attr("value", value.user_id).text(value.name));
                            });
                        }
                    }
                    if (!response.workflow_target_date) {
                        $(ansopdiv).find('#workflow_target_date' + question_id).val('');
                        $(ncmarkedDiv).find('.workflow_targetdate_div').hide();
                        if(is_target_date == 1) //Show target date only when its enabled in information tab - Target date show == 1
                        {
                            // $(ncmarkedDiv).find('#workflow_targetselection_div').show();
                            $(ncmarkedDiv).find('.wflow_target[clone_id="'+cloneId+'"]').show();
                        }
                    }
                } else {
                    $(ncmarkedDiv).find('.action-workflow-div').hide();
                    $(ncmarkedDiv).find('.action-div-normal').show();
                    $(ansopdiv).find('#workflow_userids' + question_id).val('');
                    $(ansopdiv).find('#workflow_type' + question_id).val('');
                    $(ansopdiv).find('#workflow_target_date' + question_id).val('');
                    $(ansopdiv).find("#workflow_ncform_id" + question_id).val('');

                    /*for target date validation #vipin@05Feb2024*/
                    var select_element = $(thiselement).parent().parent();
                    //var is_target_date = $(thiselement).attr('checktarget');
                    if (is_target_date == 1) {
                        select_element.find("#target_date_div" + question_id).show();
                        select_element.find("#target_date_div" + question_id).find(
                            '.m_datepicker_date_targetdate').prop('required', true);
                    } else {
                        select_element.find("#target_date_div" + question_id).hide();
                    }
                    /*end*/
                }
            }
        });
    }

    function getAnswerValue(qndiv) {
        let answerInputs = qndiv.find('[name]');
        let matchingAnswerInputs = answerInputs.filter(function() {
            return $(this).attr('name').indexOf('answer') !== -1;
        });
        let answerValue;
        if (matchingAnswerInputs.length > 0) {
            let firstInput = matchingAnswerInputs.eq(0);
            if (firstInput.is(':checkbox')) {
                answerValue = matchingAnswerInputs.filter(':checked').map(function() {
                    return this.value;
                }).get().join(', ');
            } else if (firstInput.is(':radio')) {
                answerValue = matchingAnswerInputs.filter(':checked').val();
            } else {
                answerValue = firstInput.val();
            }
        }
        return answerValue;
    }
    /*end@kiran@11082023*/

    function workflowTypeOptionLevel(thiselement, question_id) { //@mitesh@19072024 - below function might not in use
        var select_element = $(thiselement).parent().parent();
        var option_data_json = $(thiselement).find('option:selected', "#dropdownAnswertype" + question_id).attr(
            'jsonobject');
        var nc_value = select_element.find('#is_nc_marked_id' + question_id).val();
        if (option_data_json && nc_value != 0) {
            var option_data = JSON.parse(option_data_json);
            var task_responsibility_name_workflow = option_data['task_responsibility_name_workflow'];
            var workflow_userids = option_data.workflow_userids;
            if (task_responsibility_name_workflow && workflow_userids) {
                select_element.find("#task_res_divworkflow" + question_id).find('.responsibilityname_span').text(
                    task_responsibility_name_workflow);
                select_element.find("#workflow_userids" + question_id).val(workflow_userids);
                select_element.find("#NCmarkedDiv" + question_id).show();
                select_element.find("#task_res_divworkflow" + question_id).show();
                select_element.find("#target_date_div" + question_id).show();
                select_element.find("#target_date_divworkflow" + question_id).hide();
                select_element.find("#task_res_div" + question_id).hide();
                return;
            }
            select_element.find("#workflow_userids" + question_id).val("");
            select_element.find("#workflow_type" + question_id).val("");
            select_element.find("#NCmarkedDiv" + question_id).show();
            select_element.find("#target_date_div" + question_id).show();
            select_element.find("#task_res_div" + question_id).show();
            select_element.find("#task_res_divworkflow" + question_id).hide();
            return;
        }
        return;
    }

    function answerRemarkClicked(thiselement, question_id, check) {
        if (check) {

            $(thiselement).parent().parent().find("#AnswerRemarkDiv" + question_id).toggle();
            $(thiselement).parent().parent().find(".AnswerRemarkAdd" + question_id).toggleClass("active-icon");
        }
    }

    function isRNCMarked(thiselement, question_id) {
        var select_element = $(thiselement).parent().parent();
        var rnc_value = select_element.find('#is_rnc_id' + question_id).val();
        if (rnc_value != 0) {
            select_element.find('#is_rnc_id' + question_id).val(0);
            select_element.find(".RNCMarked" + question_id).removeClass("active-icon");
        } else {
            select_element.find('#is_rnc_id' + question_id).val(1);
            select_element.find(".RNCMarked" + question_id).addClass("active-icon");
        }
    }
    var range_que = <?php echo json_encode($range_que); ?>;

    function isNAMarked(thiselement, question_id,question_type='') {
        let cloneId = thiselement?thiselement.getAttribute('clone_id'):'0';
        if(question_type)
        {
            //@mitesh@28062024 - on click of NA clear the drill down selected value and options
            getDrillDownSelect("3",question_id,question_type.toLowerCase());
        }

        var select_element = $(thiselement).parent().parent();
        var na_value = select_element.find('#is_na_id' + question_id).val();
        if (na_value != 0) {
            //Enabled NA
            select_element.find('#is_na_id' + question_id).val(0);
            select_element.find(".NAMarked" + question_id).removeClass("active-icon");

            $(thiselement).parents().eq(3).find('#dropdownAnswertype' + question_id+"_"+cloneId).removeAttr('disabled');
            $(thiselement).parents().eq(3).find('#resourceAnswertype' + question_id).removeAttr('disabled');
            /*Disable all other options */
            $(thiselement).parents().eq(3).css("background", "none");
            $(thiselement).parents().eq(3).css("pointer-events", "all");
            $(thiselement).parents().eq(3).find("[data-custom-validation1]").each(function() {
                $(this).removeAttr("data-custom-validation1"); //remove the custom validation attribute
                $(this).attr("required", "true"); // add 'required' attribute
            });
            // $(thiselement).parents().eq(3).find("input").prop('required',true);
            $(thiselement).parents().eq(3).find("select").prop('required', true);

            /* end */

        } else {
            // $('#radio-button-error' + uniqueArray[i]).hide();
            //Disabled NA
            select_element.find('#is_na_id' + question_id).val(1);
            select_element.find(".NAMarked" + question_id).addClass("active-icon");

            $(thiselement).parents().eq(3).find('#numberidv' + question_id).val('');
            $(thiselement).parents().eq(3).find('#Textbox' + question_id).val('');
            $(thiselement).parents().eq(3).find('#emailId' + question_id).val('');
            $(thiselement).parents().eq(3).find('#dateId' + question_id).val('');
            $(thiselement).parents().eq(3).find('#dateTimeId' + question_id).val('');
            $(thiselement).parents().eq(3).find('#timeId' + question_id).val('');
            $(thiselement).parents().eq(3).find('#QrBarCodeid' + question_id).val('');
            $(thiselement).parents().eq(3).find('.radioId' + question_id).prop("checked", false);
            $(thiselement).parents().eq(3).find('#answer_remark' + question_id).val('');
            $(thiselement).parents().eq(3).find('#audit_temp_image_id' + question_id).val('');
            $(thiselement).parents().eq(3).find('#audit_temp_image_file_id' + question_id).val('');
            $(thiselement).parents().eq(3).find('#answer_attachment_file' + question_id).val('');
            $(thiselement).parents().eq(3).find('#audit_temp_file_id' + question_id).val('');
            $(thiselement).parents().eq(3).find('#answer_file' + question_id).val('');
            $(thiselement).parents().eq(3).find('.cameraImagePreview' + question_id).html('');
            $(thiselement).parents().eq(3).find('#numberidv' + question_id).attr('style',
                'border-color:lightgray !important');
            $(thiselement).parents().eq(3).find('#numberidv' + question_id + '-error').attr('style', 'display: none');
            $(thiselement).parents().eq(3).find('.checkboxquestion' + question_id).prop("checked", false);

            $(thiselement).parents().eq(3).find('#target_date' + question_id).val(''); //@maulik@05-06-2024

            /* Code commented by @mitesh@02072024 - As hide-questions-div will no longer exist in DOM
            
            //@shraddha@17052024 - empty-values/hide all childrens of dropdownAnswertype
            $(".hide-questions-div" + question_id).css('display', 'none'); //@shraddha@17052024
            $(".hide-questions-div" + question_id).find("input[type=text]").val(''); //@shraddha@17052024
            $(".hide-questions-div" + question_id).find($("input[type='checkbox']")).prop('checked',
                false); //@shraddha@17052024
            */
            
            /* Code commented by @mitesh@02072024 - As hide-questions-div will no longer exist in DOM
            // ---------------------------------- @maulik@04-06-2024 -------------------------------
            $(".hide-questions-div" + question_id).find("input[type=number]").val(''); //
            $(".hide-questions-div" + question_id).find($("input[type='radio']")).prop('checked', false);
            $(".hide-questions-div" + question_id).find('#option_question_dropdownAnswer' + question_id).prop('disabled', true);
            $(".hide-questions-div" + question_id).find('#option_question_dropdownAnswer' + question_id).val('').trigger('change');

            // @Maulik@04-06-2024 - unselect selected image from file control
            var optionId = $(".hide-questions-div" + question_id).find($("input[type='file']")).attr('data-id');
            $(".hide-questions-div" + question_id).find('#answer_file' + optionId).val('').attr("required", "true");
            $(".hide-questions-div" + question_id).find('img').css("display", "none");
            $(".hide-questions-div" + question_id).find(".audit_temp_image_cls").val('');
            // ------------------------------------------------------------------------------------
            */

            //@shraddha@15052024 - disable selectbox
            $(thiselement).parents().eq(3).find('#dropdownAnswertype' + question_id+"_"+cloneId).prop('disabled', true);
            //@shraddha@15052024 -  deselect value from selrctbox
            $(thiselement).parents().eq(3).find('#dropdownAnswertype' + question_id+"_"+cloneId).val('').trigger('change');

            $('#select2-dropdownAnswertype' + question_id + '-container').removeAttr('style'); //@maulik@22052024 -  remove selected color when clicking on NA

            $("#select-task_responsibility_id" + question_id).val('').trigger('change'); //@shraddha@17052024

            //@shraddha@15052024-disable selectbox
            $(thiselement).parents().eq(3).find('#resourceAnswertype' + question_id).prop('disabled', true);
            //@shraddha@15052024-deselect value from selrctbox
            $(thiselement).parents().eq(3).find('#resourceAnswertype' + question_id).val('').trigger('change');

            $(thiselement).parents().eq(3).find('#userAnswertype' + question_id).val('').trigger('change');
            $(thiselement).parents().eq(3).find('#materialAnswertype' + question_id).val('').trigger('change');
            $(thiselement).parents().eq(3).find('#apiAnswertype' + question_id).val('').trigger('change');
            $(thiselement).parents().eq(3).find('#linkedAnswertype' + question_id).val('').trigger(
                'change'); //answer_attachment_file109418
            $(thiselement).parents().eq(3).find('#shiftAnswertype' + question_id).val('').trigger('change');


            <?php if ($is_range == '1') { ?>
                if (range_que.includes(question_id)) {
                    var minval = $('#vrange_slider' + question_id).data('slider').min;
                    $('#vrange_slider' + question_id).slider('setValue', minval);
                    $('#vrange_slider' + question_id).removeClass('slide_changed');
                    $('#vrange_slider' + question_id).trigger('slideStart');
                    rangeslidervalue();
                }
            <?php } ?>

            // for nc

            let qndiv = $(thiselement).closest('.question-ans-options');
            let ansopdiv = $(thiselement).closest('.answer-extra-options');
            let ncmarkedDiv = $(ansopdiv).find('#NCmarkedDiv' + question_id);
            $(ansopdiv).find('.NCMarked' + question_id).removeClass('active-icon');
            $(ansopdiv).find('.IMarked' + question_id).removeClass('active-icon'); //@mitesh@22082024 Remove active-icon while click on NC
            $(ansopdiv).find('.RNCMarked' + question_id).removeClass('active-icon'); //@mitesh@22082024 Remove active-icon while click on NC
            $(ansopdiv).find('.AnswerRemarkAdd' + question_id).removeClass('active-icon'); //@mitesh@22082024 Remove active-icon while click on NC
            $(ansopdiv).find('#is_improvement_id' + question_id).val(''); //@mitesh@22082024 Remove hidden value while click on NC
            $(ansopdiv).find('#is_rnc_id' + question_id).val(''); //@mitesh@22082024 Remove hidden value while click on NC
            $(ansopdiv).find('#workflow_userids' + question_id).val('');
            $(ansopdiv).find('#workflow_type' + question_id).val('');
            $(ansopdiv).find('#workflow_target_date' + question_id).val('');
            $(ansopdiv).find("#workflow_ncform_id" + question_id).val('');
            ncmarkedDiv.hide();
            let ncmarked_input = $(ansopdiv).find('#is_nc_marked_id' + question_id);
            ncmarked_input.val('0');

            //end

            /*Disable all other options */
            $(thiselement).parents().eq(3).css("background", "whitesmoke");
            $(thiselement).parents().eq(3).css(
                "pointer-events", "none");
            // $(thiselement).parents().eq(3).find("input").prop('required',false);
            $(thiselement).parents().eq(3).find("[required]").each(function() {
                $(this).removeAttr("required"); // remove the 'required' attribute
                $(this).attr("data-custom-validation1", "true"); // add a custom validation attribute
            });
            var clone = $(".answer_number_field_" + question_id+"[clone_id="+cloneId+"]").first().clone().val('');
            $('.AnswerNumberFieldDiv'  + question_id+"[clone_id="+cloneId+"]").html(clone);
            $(thiselement).parents().eq(3).find("select").prop('required', false);
            $(thiselement).css('pointer-events', 'all');
            /* end */

            //@kiran@18102023
            $(thiselement).parents().eq(5).find('.radio-view-button').removeAttr('style');
            $(thiselement).parents().eq(
                1);
            
            // @maulik@28062024 - remove selected attachment when NA is clicked
            $(thiselement).parents().find('#answer_image'+question_id).val('');
        }

    }

    function markedAsImprovement(thiselement, question_id) {
        var select_element = $(thiselement).parent().parent();
        var imp_value = select_element.find('#is_improvement_id' + question_id).val();
        if (imp_value != 0) {
            select_element.find('#is_improvement_id' + question_id).val(0);
            select_element.find(".IMarked" + question_id).removeClass("active-icon");
        } else {
            select_element.find('#is_improvement_id' + question_id).val(1);
            select_element.find(".IMarked" + question_id).addClass("active-icon");
        }
    }

    function markedASNcHold(thiselement, question_id) {
        let select_element = $(thiselement).closest('.question-ans-options');
        //var select_element = $(thiselement).parent().parent().parent();
        var nchold_value = select_element.find('#is_nc_hold' + question_id).val();
        if (nchold_value != 0) {
            select_element.find('#is_nc_hold' + question_id).val(0);
            select_element.find(".NCHoldMarked" + question_id).removeClass("active-icon");
        } else {
            select_element.find('#is_nc_hold' + question_id).val(1);
            select_element.find(".NCHoldMarked" + question_id).addClass("active-icon");
        }
    }

    /*function imageIconClicked(thiselement,question_id){
    	$("#imageAttacheDiv"+question_id).toggle();
    	$(".ImageAddShow"+question_id).toggleClass("active-icon");
    }*/

    function apiDropdownChange(thiselement, question_id) {
        var cloneId = $(thiselement).attr("clone_id");
        cloneId = cloneId?cloneId:0;
        getDrillDownSelect("4",question_id,'api',null,cloneId);

        $(thiselement).parent().parent().find(".apitype_labeldata" + question_id).html("");
        var apioption_json = $('option:selected', thiselement).attr('api_parameters_object');
        if (apioption_json) {
            var apidata = JSON.parse(apioption_json);
            if(apidata.length){
                var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
                for (var i = 0; i < apidata.length; i++) {
                    htmlappend += "<p><strong>" + apidata[i].key + "</strong> : " + apidata[i].value + "</p>";
                }
                htmlappend += "</div>";
                $(thiselement).parent().parent().find(".apitype_labeldata" + question_id).html(htmlappend);
            }
        }
        //@kiran@19062024 - Store option ID for api answer
        selected_option_id = $(thiselement).find('option:selected').attr('data-optionid');
        $(thiselement).closest('.sectionQuestions').find('#fvf_main_field_option_id' + question_id).val(selected_option_id);
        //End
    }

    function radioOptionSelected(thiselement, question_id, enable_color_code_flag, is_color_flag, a,
        is_option_remark_required,taskResposiblityId = '',callFrom='') {
        var cloneId = $(thiselement).attr("clone_id");
        cloneId = cloneId?cloneId:0;

        getDrillDownSelect("5",question_id,'radio',thiselement,cloneId);    
        
        let resultdata = a;
        //getOptionId(thiselement, question_id, 'checked', 'idname');

        let answerRemarkDivSelector = "AnswerRemarkDiv"+question_id;//@mitesh@18072024 - LOGIC - Select AnswerDiv based on AnswerRemarkDiv{questionId} && clone_id attribute so it will be unique 
        //alert(answerRemarkDivSelector+" -- "+is_option_remark_required);
        if (is_option_remark_required == '1') {
            //alert('hii');    
            // $('#AnswerRemarkDiv' + question_id).show();//@mitesh@saveasdraft@18072024-- commented
            $("div[data-id="+answerRemarkDivSelector+"][clone_id="+cloneId+"]").show();
            var select_element = $(thiselement).closest(".question-ans-options");
            var remarkdiv = select_element.find('#AnswerRemarkDiv' + question_id).find('textarea');
            remarkdiv.attr('required', true);
            //$('#AnswerRemarkDiv'+question_id).attr('required', true); 
            //vipin@10Jan2023
            select_element.find('.AnswerRemarkAdd' + question_id).addClass('active-icon');
            select_element.find('.AnswerRemarkAdd' + question_id).attr('onclick', "return answerRemarkClicked(this,'" +
                question_id + "',false)");
            //end
        } else if (is_option_remark_required == '0') {
            var select_element = $(thiselement).closest(".question-ans-options");
            var remarkdiv = select_element.find('#AnswerRemarkDiv' + question_id).find('textarea');
            remarkdiv.removeAttr('required');

            remarkdiv.val('');
            //vipin@10Jan2023
            //$('#AnswerRemarkDiv' + question_id).hide();//@mitesh@saveasdraft@18072024-- commented
            $("div[data-id="+answerRemarkDivSelector+"][clone_id="+cloneId+"]").hide();
            select_element.find('.AnswerRemarkAdd' + question_id).removeClass('active-icon');
            select_element.find('.AnswerRemarkAdd' + question_id).attr('onclick', "return answerRemarkClicked(this,'" +
                question_id + "',true)");
            //end
        }

        /*
        //@kiran@31-5-23 commented code because radio as button not working
        var spanid = '#color_code_'+question_id+'_'+enable_color_code_flag+'_'+resultdata;
        var colordata = 'color:'+is_color_flag+' !important';
        var colorvalchangeid = $("#colorvalchangeid").val();
        $(colorvalchangeid).attr('style', 'color:black !important');
		if(($(thiselement).is(':checked')) && enable_color_code_flag == '1') { 
	        $(spanid).attr('style', colordata);
		}else{
			 $(spanid).attr('style', 'color:black !important');
		}
        $("#colorvalchangeid").val(spanid);*/

        /*@kiran@31-5-23 radio as button color change on select*/
        $(thiselement).parents('.question-ans-options').find('.radio-view-button').css('background-color', '#eee');
        $(thiselement).parents('.question-ans-options').find('.radio-view-button').css('color', '#000');
        $(thiselement).closest('.radio-view-button').css('color', '#fff');
        if (enable_color_code_flag == '1' && is_color_flag != '') {
            $(thiselement).closest('.radio-view-button').css('background-color', is_color_flag);
        } else {
            $(thiselement).closest('.radio-view-button').css('background-color', '#000');
        }
        /*end */

        /*@Kiran@14-6-23&&23-10-2023 Calculate Radio answer as score */
        let max_number = parseFloat($(thiselement).attr("maxqnum"));
        let scoreradio_value = parseFloat($(thiselement).attr("radiovalue"));
        scoreradio_value = !isNaN(scoreradio_value) ? scoreradio_value : 0;
        if (!isNaN(max_number) && !isNaN(scoreradio_value) && max_number > 0) {
            totalScoreGivenAr[question_id] = scoreradio_value;
            totalScoreAr[question_id] = max_number;
            calculateTotalScoreValue();
        }
        /*end*/


        var is_notok_flag = $(thiselement).attr("rel");
        var workflow_type = $(thiselement).attr("data-rel");
        var select_element = $(thiselement).closest(".question-ans-options");
        
        if (is_notok_flag && is_notok_flag != 0 && callFrom=='') {
            var thisnc = $(thiselement).parents('.question-ans-options').find('.NCMarked' + question_id);
            // var thisnc = $('.NCMarked' + question_id+"[clone_id='"+cloneId+"']");//@mitesh@29072024 - NC element selection based on question id and clone id
            $(thisnc).removeClass('active-icon');            
            markAsNCchecked(thisnc, question_id,cloneId,taskResposiblityId);
            return;
            //commented by #vipin@16Jan2024
            // select_element.find('#is_nc_marked_id'+question_id).val(1);
            // select_element.find(".NCMarked"+question_id).addClass("active-icon");
            // if(workflow_type !=1){
            // 	select_element.find("#NCmarkedDiv"+question_id).show();
            // }
            // //vipin#20Nov2023
            // if(workflow_type > 0){
            // 	select_element.find(".action-div-normal").hide();
            // 	select_element.find(".action-workflow-div").show();
            // }
            // else
            // {
            // 	select_element.find(".action-div-normal").show();
            // 	select_element.find(".action-workflow-div").hide();
            // }
            // //end
            // select_element.find("#target_date_div"+question_id).show();
            // select_element.find("#task_res_div"+question_id).show();
            // return;
        }

        var remarkcheck = $(thiselement).attr("remarkcheck");
        var remarkdiv = select_element.find('#AnswerRemarkDiv' + question_id).find('textarea');
        /*if(remarkcheck == 1){
        	remarkdiv.attr('required',true);
        }else{
        	remarkdiv.removeAttr('required');
        }*/


        select_element.find("#NCmarkedDiv" + question_id).hide();
        select_element.find('#is_nc_marked_id' + question_id).val(0);
        select_element.find(".NCMarked" + question_id).removeClass("active-icon");

        return;
    }
</script>

<!-- Signature -->
<script type="text/javascript" src="<?= site_url(); ?>assets/js/signaturepad/signature_pad.min.js"></script>
<script type="text/javascript">
    if(document.getElementById('signature-pad')) //@mitesh@28062024-To prevent signature pad error in console if there is no signratre related question in form
    {
        var signaturePad = new SignaturePad(document.getElementById('signature-pad'));
        var saveButton = document.getElementById('save_signature');
        var cancelButton = document.getElementById('clear_signature');
        cancelButton.addEventListener('click', function(event) {
            signaturePad.clear();
            document.getElementById('auditor_signature').value = "";
        });
        $('form').submit(function(e) {
            if (signaturePad.isEmpty()) {
                document.getElementById('auditor_signature').value = "";
            } else {
                var data = signaturePad.toDataURL('image/png');
                if (data) {
                    document.getElementById('auditor_signature').value = data;
                }
            }
        });
    }
</script>
<!-- end signature -->

<!-- Material qty api -->
<script type="text/javascript">
    function materialSelected(thiselement, type, id) {
        $(thiselement).parent().find("#materialqtyDiv" + type + id).show();
        $(thiselement).parent().find("#materialQtyLabel" + type + id).text("");
        if (type == 'Main') {
            getOptionId(thiselement, id, 'selected', 'data-id');
        }
    }

    function fetchMaterialQty(thiselement, type, id) {
        var material_id = $(thiselement).parent().parent().find("#materialAnswerType" + type + id).find(":selected").attr(
            "data-id");
        if (material_id) {
            $.ajax({
                url: site_url + "admin/web/formviaform/findmaterialqty?is_open_url=<?= $is_open_url ?>",
                type: "GET",
                data: {
                    material_id: material_id
                },
                success: function(res) {
                    $(thiselement).parent().find("#materialQtyLabel" + type + id).text(res);
                }
            });
        }
    }
</script>
<!-- End -->

<!-- Check is nc assigned -->
<script type="text/javascript">
    /*
    //@mitesh@02072024-is_single_nc key not exist in new api
    var is_single_nc = "<?= "";//$other_data->is_single_nc;//@mitesh@02072024-is_single_nc key not exist in new api ?>";
    var single_nc_fieldid = '<?= $single_nc_fieldid; ?>';
    if (is_single_nc == 1) {
        $(document).on('submit', function(e) {
            var alert_message =
                "You have not assigned a task for this audit. Please raise an NC to proceed with this submission";
            var workflow_type_nc = $("#workflow_type" + single_nc_fieldid).val();
            var is_nc_marked_id_nc = $("#is_nc_marked_id" + single_nc_fieldid).val();
            var task_responsibility_id_nc = $('#select-task_responsibility_id' + single_nc_fieldid).find(
                ":selected").val();
            if ((workflow_type_nc > 0)) {
                let isHidden = $("#NCmarkedDiv" + single_nc_fieldid).find("#workflow_userselection_div").is(
                    ":hidden");
                let workflow_drp_value = $("#NCmarkedDiv" + single_nc_fieldid).find("#workflow_userselection_div")
                    .find(':selected').val();
                let is_drp_workflow = 0;
                if (is_nc_marked_id_nc == 0 || (!isHidden && !workflow_drp_value)) {
                    alert(alert_message);
                    $("#submitBtn").removeAttr('disabled');
                    e.preventDefault();
                }
            } else if (!task_responsibility_id_nc && task_responsibility_id_nc !== 'undefined') {
                alert(alert_message);
                $("#submitBtn").removeAttr('disabled');
                e.preventDefault();
            }
        });
    }
    */
</script>
<!-- End -->

<style type="text/css">
    .democlass {
        display: block;
        margin-left: 965px;
        margin-bottom: 16px;
    }
</style>

<script type="text/javascript">
    var is_fvf_main_plant = "<?= $other_data->is_fvf_main_plant; ?>";
    var is_fvf_main_area = "<?= $other_data->is_fvf_main_area; ?>";
    var is_fvf_main_line = "<?= $other_data->is_fvf_main_line; ?>";
    var is_fvf_main_resource = "<?= $other_data->is_fvf_main_resource; ?>";
    var is_fvf_main_subresource = "<?= $other_data->is_fvf_main_subresource; ?>";
    var fvf_schedule_id = "<?= $fvf_schedule_id; ?>";
    var form_id = "<?= $fvf_main_form_id; ?>";
    var sitecount = "<?= $sitecount; ?>";
    var plantlist = "<?= count($plantlist); ?>";

    if (is_fvf_main_plant != 0) {
        var trigger = sitecount == 1 ? "change" : "none";
        if($("#infra_siteid").val())
        {
            var site_id = $("#infra_siteid").val();
            $("#infra_plantid").empty();
            $("#infra_areaid").empty();
            plantlistInfra(site_id);
        }
        $("#infra_siteid").on("change", function(e) {
            var site_id = $(this).val();
            $("#infra_plantid").empty();
            $("#infra_areaid").empty();
            plantlistInfra(site_id);
        }).trigger(trigger);

        function plantlistInfra(site_id) {
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/plantlist?is_open_url=<?= $is_open_url ?>",
                data: {
                    site_id: site_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function(data) {
                    var plants_dp = $("#infra_plantid");
                    plants_dp.empty();

                    var plantcount = data.length;
                    if (plantcount != 1) {
                        plants_dp.append("<option value=\"\"></option>");
                    }

                    $.each(data, function(key, value) {
                        plants_dp.append("<option value=\"" + value.plant_id + "\">" + value
                            .plant_name + "</option>");
                    });

                    if (is_fvf_main_area != 0 && plantcount == 1) {
                        arealistInfra(data[0].plant_id);
                    }
                }
            });
        }
    }
    if (is_fvf_main_area != 0) {
        var trigger = plantlist == 1 ? "change" : "none";
        if($("#infra_plantid").val())
        {
            var plant_id = $("#infra_plantid").val();
            $("#infra_areaid").empty();
            arealistInfra(plant_id);
        }
        $("#infra_plantid").on("change", function(e) {
            var plant_id = $(this).val();
            $("#infra_areaid").empty();
            arealistInfra(plant_id);
        }).trigger(trigger);

        function arealistInfra(plant_id) {
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/arealist?is_open_url=<?= $is_open_url ?>",
                data: {
                    plant_id: plant_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function(data) {
                    var area_dp = $("#infra_areaid");
                    area_dp.empty();

                    var areacount = data.length;
                    if (typeof areacount != 'undefined' && areacount != 1) {
                        area_dp.append("<option value=\"\"></option>");
                    }

                    $.each(data, function(key, value) {
                        area_dp.append("<option value=\"" + value.department_id + "\">" + value
                            .department_name + "</option>");
                    });

                    if (is_fvf_main_line != 0 && typeof areacount != 'undefined' && areacount == 1) {
                        linelistInfra(data[0].department_id);
                        areaNcUsers(data[0].department_id); //@kiran@25042024#areawisencusers
                    } else if (is_fvf_main_resource != 0 && typeof areacount != 'undefined' && areacount == 1) {
                        resourcelistInfra(data[0].department_id);
                        areaNcUsers(data[0].department_id); //@kiran@25042024#areawisencusers
                    }
                }
            });
        }
    }

    /* Area wise responsiblity change */
    if($("#infra_areaid").val())
    {
        var area_id = $("#infra_areaid").val();
        areaNcUsers(area_id);
    }
    $("#infra_areaid").on("change", function(e) {
        var area_id = $(this).val();
        areaNcUsers(area_id);
    }).trigger("change"); //@kiran@10072023 added trigger-change
    function areaNcUsers(area_id) {
        $.ajax({
            type: 'GET',
            url: site_url +
                "admin/form_via_form/webaudit/FormViaFormWebController/areaNcUsers?is_open_url=<?= $is_open_url ?>",
            data: {
                area_id: area_id,
                form_id: form_id
            },
            dataType: "json",
            success: function(data) {
                var ncdrp = $(".ncusers_cls");
                ncdrp.empty();
                var areacount = data.length;
                if (typeof areacount != 'undefined' && areacount != 1) {
                    ncdrp.append("<option value=\"\"></option>");
                }
                $.each(data, function(key, value) {
                    ncdrp.append("<option value=\"" + value.user_id + "\">" + value.name + "</option>");
                });
            }
        });
    }
    /* end */

    if (is_fvf_main_line != 0) {

        if($("#infra_areaid").val())
        {
            var area_id = $("#infra_areaid").val();
            $("#infra_lineid").empty();
            $("#infra_resourceid").empty();
            linelistInfra(area_id);
        }
        $("#infra_areaid").on("change", function(e) {
            var area_id = $(this).val();
            $("#infra_lineid").empty();
            $("#infra_resourceid").empty();
            linelistInfra(area_id);
        }).trigger("change");

        function linelistInfra(area_id) {
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/linelist?is_open_url=<?= $is_open_url ?>",
                data: {
                    area_id: area_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function(data) {
                    var line_dp = $("#infra_lineid");
                    line_dp.empty();
                    var linecount = data.length;
                    if (linecount != 1) {
                        line_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                        line_dp.append("<option value=\"" + value.line_id + "\">" + value.line_name +
                            "</option>");
                    });

                    if (is_fvf_main_resource != 0 && typeof linecount != 'undefined' && linecount == 1) {
                        resourcelinelistInfra(data[0].line_id);
                    }
                }
            });
        }
    } else if (is_fvf_main_resource != 0) {

        if($("#infra_areaid").val())
        {
            var area_id = $("#infra_areaid").val();
            $("#infra_resourceid").empty();
            resourcelistInfra(area_id);
        }
        $("#infra_areaid").on("change", function(e) {
            var area_id = $(this).val();
            $("#infra_resourceid").empty();
            resourcelistInfra(area_id);
        }).trigger("change");

        function resourcelistInfra(area_id) {
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/resourcelist?is_open_url=<?= $is_open_url ?>",
                data: {
                    area_id: area_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function(data) {
                    var resource_dp = $("#infra_resourceid");
                    resource_dp.empty();
                    var resourcecount = data.length;
                    if (resourcecount != 1) {
                        resource_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                        resource_dp.append("<option value=\"" + value.resource_id + "\">" + value
                            .resource_name + "</option>");
                    });

                    if (is_fvf_main_subresource != 0 && typeof resourcecount != 'undefined' && resourcecount ==
                        1) {
                        subResourcelistInfra(data[0].resource_id);
                    }
                }
            });
        }
    }

    if (is_fvf_main_resource != 0) {

        if($("#infra_lineid").val())
        {
            var line_id = $("#infra_lineid").val();
            $("#infra_resourceid").empty();
            resourcelinelistInfra(line_id);
        }

        $("#infra_lineid").on("change", function(e) {
            var line_id = $(this).val();
            $("#infra_resourceid").empty();
            resourcelinelistInfra(line_id);
        }).trigger("change");

        function resourcelinelistInfra(line_id) {
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/resourcelinelist?is_open_url=<?= $is_open_url ?>",
                data: {
                    line_id: line_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function(data) {
                    var resource_dp = $("#infra_resourceid");
                    resource_dp.empty();
                    var resourcecount = data.length;
                    if (resourcecount != 1) {
                        resource_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                        resource_dp.append("<option value=\"" + value.resource_id + "\">" + value
                            .resource_name + "</option>");
                    });

                    if (is_fvf_main_subresource != 0 && typeof resourcecount != 'undefined' && resourcecount ==
                        1) {
                        subResourcelistInfra(data[0].resource_id);
                    }
                }
            });
        }
    }

    if (is_fvf_main_subresource != 0) {

        if($("#infra_resourceid").val())
        {
            var resource_id = $("#infra_resourceid").val();
            $("#infra_subresourceid").empty();
            subResourcelistInfra(resource_id);
        }

        $("#infra_resourceid").on("change", function(e) {
            var resource_id = $(this).val();
            $("#infra_subresourceid").empty();
            subResourcelistInfra(resource_id);
        }).trigger("change");

        function subResourcelistInfra(resource_id) {
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/subresourcelist?is_open_url=<?= $is_open_url ?>",
                data: {
                    resource_id: resource_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function(data) {
                    var subresource_dp = $("#infra_subresourceid");
                    subresource_dp.empty();
                    var subresourcecount = data.length;
                    if (subresourcecount != 1) {
                        subresource_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                        subresource_dp.append("<option value=\"" + value.subresource_id + "\">" + value
                            .subresource_name + "</option>");
                    });
                }
            });
        }

    }
</script>

<script type="text/javascript">
    var cloneId = <?=$sectionlist?(count($sectionlist)+1):1?>;

    function repeatSection(thisa, section_id, section_name,section_repeat_no=0) {
        // $('#mySelect2').select2('destroy');
        var originalSection = $("#sectionQuestionId" + section_id);
        originalSection.find('.select2removed').each(function() {
            if ($(this).data('select2')) {
                $(this).select2('destroy');////@mitesh@19072024 - Destroying only clonning div select2
            }
        });

        // Clone the section
        var clone = originalSection.clone();
        
        //@mitesh@01072024-Clear option value of drilldown in clonned html
        clone.find("select.drillDown-select").html("<option value=''>--- Select Answer ---</option>");
        clone.find("select").val("");
        clone.find("input:text").val("");
        clone.find("input.hidden_answer_id").val("");//@mitesh@saveasdraft - Empty the hidden answer id in case of saveasdraft 
        clone.find("input:file").val("");
        clone.find("textarea").val(""); //@kiran@30042024
        clone.find('input[id^="audit_temp_image_id"]').val("");
        clone.find('div[class^="cameraImagePreview"]').html("");
        // clone.find('select.type_dropdown').each(function(){ //@mitesh@19072024 - bind dynamic id to each Dropdown for select2
        //     console.log($(this).attr('id',"dropdownAnswertype"+$(this).data('questionid')+"_"+cloneId));
        // });
        clone.find('.clone_div').attr("clone_id",cloneId).hide();//@mitesh@19072024- while clonning hide the div having clone_div class (Example - ansewe remark div )
        clone.find('.clone_div_show').attr("clone_id",cloneId);//@mitesh@23072024
        clone.find('.NCmarkedDiv').css('display', 'none');//@mitesh@23072024 - hide task responsibility parent div while clonning
        
        clone.find(".answer_remark_div").each(function(){ //@mitesh@24072024-To show remark if is_remark_mantatory==1
            if($(this).attr("is_answer_remark_require") == 1)
            {
                $(this).show();
            }
        });
        
        clone.find("input:checkbox").prop("checked", "");
        clone.find("input:radio").prop("checked", "");
        clone.find(".question-ans-options > div > img").removeAttr("src");
        clone.find("button").attr("id", "#sectionQuestionId" + section_id);

        //@mitesh@01072024--Bind clone_id attribute to each drilldown question type
        clone.find("input,select").each(function(){
            $(this).attr("clone_id", cloneId).attr('data-clone_id',$(this).attr('id')+'_'+cloneId).attr("data-uniquesectioncount", cloneId);
        });
        
        clone.find('select > option').each(function(){ //Each clonning select>option must have fvf-answer-id blank so it will not bind previous question answer into hidden question answer while Repeat section
            $(this).attr("data-fvf-answer-id", '');
        });

        //@mitesh@02072024--Add dynamic class to hidden-question-list div so it can be manage to bind hidden question list after ajax call
        clone.find(".hidden-question-list").attr("clone_id", cloneId).attr('data-clone_id','hidden-question-list_'+cloneId);

        clone.find(".btn-dark").css({
            "display": "block",
            "margin-left": "93%",
            "padding": "1px 6px",
            "margin-bottom": "16px"
        });

        //clone.find("#newSectionName").html('<b>'+section_name+' '+cloneId+'</b>');
        //clone.find("#newSectionName").parent().css({"border": ""});

        //@kiran@10092023
        let repeatCount = $(`.repeatCountNumber${section_id}`).length;
        clone.find(`.repeatCountNumber${section_id}`).html(++repeatCount);

        $(`.repeatCountNumberBtn${section_id}`).html(repeatCount);

        clone.find(".audit_temp_image_cls").val("");
        clone.find("#sectionQuestionId" + section_id).addClass('sectin_' + cloneId);
        var names = clone.find('[name*="["]');
        $(clone).find(".hide-questions-div-section" + section_id).html("");//@mitesh@02072024-Empty the hide question html as it will bind based on selected option via ajax call
        clone.find('[name*="["]').attr('name', function(index, attr) {
            if (attr) {
                var split = attr.split("-");
                if (typeof split[1] != 'undefined') {
                    var split2 = split[1].substring(1);
                    return form_value = split[0] + "-" + cloneId + split2;
                }
            }
        });
        /*var name_radio = clone.find('input[type=radio]').attr("name");
	 	if(name_radio){
		 	name_radio_ex = name_radio.split('[');
			strFile = name_radio_ex[name_radio_ex.length-1];
			name_radio_ex[name_radio_ex.length-1] = cloneId+']';
			var name_radio_new = name_radio_ex.join('[');
		 	clone.find('input[type=radio]').attr('name',name_radio_new);
	 	}*/

        /*@kiran@29092023 - reset scoring on repeat*/
        clone.find('.range_sliderdiv').find('.slider-horizontal').remove();
        clone.find(".ex5").each(function() {
            var sliderInput = $(this);
            var min = parseFloat(sliderInput.attr("data-slider-min"));
            var max = parseFloat(sliderInput.attr("data-slider-max"));
            var step = parseFloat(sliderInput.attr("data-slider-step"));
            sliderInput.slider({
                min: min,
                max: max,
                step: step,
                value: 0
            });
            clone.find(".range_sliderdiv").find('input').prop("required", true);
        });
        clone.find('.radio-view-button').removeAttr('style');
        clone.find("input[type='date']").val("");
        clone.find("input[type='email']").val("");
        clone.find("input[type='number']").val("");
        clone.find("input[type='number']").removeAttr('style');
        clone.find("[class^='checkboxquestionvalue']").val("");
        /*end*/

        /* @Maulik@06062024 - Removed selected NA/NC in repeted section */
        clone.find('.question-flags-icons span.active-icon').removeClass('active-icon');
        clone.find('.question-div').removeAttr('style');
        clone.find("input[type='hidden'].na_id_hidden").val(0);
        // end

        clone.find('.apitype_labeldata').html("");//@mitesh@02072024-Empty the API Details DIV

        clone.find(".number_value_add_more").each(function(){ //@mitesh@23072024 - Number value - if first section (clonned section) having more than 1 Number value fields then remove extra fields in clonning sectinon 
            $(this).remove();
        });

        cloneId++;
        clone.appendTo('#cloneAppendDiv' + section_id+'_'+section_repeat_no);
        // $('#cloneAppendDiv' + section_id + '_' + section_repeat_no).find('.select2removed').select2().trigger("change");//@mitesh@19072024 - Triggered change event
        $('#cloneAppendDiv' + section_id + '_' + section_repeat_no).find('.select2removed').select2();//@mitesh@24072024 - Removed due to some error
        
        // $('.select2removed').select2();
        
        //originalSection.find('.select2removed').each(function() {
            // $(this).select2().trigger("change");
            //$(this).trigger("change");//@mitesh@19072024 - To change the dropdown color if applied
        //});
    }
</script>

<script type="text/javascript">
    function deleteSection(id, thiselement) {

        $(thiselement).closest(id).remove();
    }
</script>
<script type="text/javascript">
    function fetchApiDataHideQuestion(thiselement, question_id,cloneId="0") {

        var ingredientQn = 15587;
        if (ingredientQn != question_id) {
            return;
        }

        var drpAnswer = $(thiselement).val();
        var drpAnswerId = $(thiselement).find('option:selected', "#dropdownAnswertype" + question_id+"_"+cloneId).attr("idname");

        $.ajax({
            type: 'GET',
            url: site_url + "admin/web/formviaform/auto-answer/hide-question?is_open_url=<?= $is_open_url ?>",
            data: {
                question_id: question_id,
                drpAnswer: drpAnswer,
                drpAnswerId: drpAnswerId
            },
            dataType: "json",
            success: function(data) {
                var batchNumberQn = data.batchNoId;
                var expiryDateQn = data.expDateId;
                var weightId = data.weightId;
                var temperatureId = data.temperatureId;
                $(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + batchNumberQn).val(data
                    .batch_no);
                $(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + expiryDateQn).val(data
                    .expiry_date);
                $(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + weightId).val(data.weight);
                $(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + temperatureId).val(data
                    .temprature);
            }
        });
    }
</script>

<script type="text/javascript">
    function fnCheckRpnValue(event) { //@mitesh@needtoconfirm - what is the use of this
        console.log($("#fvfAuditForm").valid());
        // console.log("hii");
        if ($("#fvfAuditForm").valid()) {
            var is_hira_checksheet = "<?= $other_data->is_hira_checksheet; ?>";
            if (is_hira_checksheet == 1) {
                var rpn_qtn = '<?= json_encode($rpn_qtn); ?>';
                var rpn_qtn_ar = JSON.parse(rpn_qtn);
                var rpn_value = 1;
                rpn_qtn_ar.forEach(function(element, index) {
                    var answer_drp = $("#dropdownAnswertype" + element + " option:selected").val();
                    if (answer_drp) {
                        rpn_value = parseInt(answer_drp) * parseInt(rpn_value);
                    }
                });
                var rpn_confirm = confirm("Your RPN value is " + rpn_value +
                    ". Do you wish to continue? (Fill decision matrix if value is >= 12)");
                if (!rpn_confirm) {
                    event.preventDefault();
                }
            }


        }
    }
</script>

<script type="text/javascript">
    $(document).on('click', '.infoIcon', function(e) {
        var question_id = $(this).attr("rel");
        var is_critical = $(this).attr("data-rel");
        if (question_id) {
            $.ajax({
                type: 'GET',
                url: site_url +
                    "admin/web/formviaform/webaudit/mainform/question-info?is_open_url=<?= $is_open_url ?>",
                data: {
                    question_id: question_id
                },
                dataType: "json",
                success: function(data) {console.log(data.fvf_main_field_info)
                    if (!data) {
                        return false;
                    }
                    var audit_data_ex = data.last_audits;
                    if (audit_data_ex) {
                        var audit_html = "";
                        audit_html += `
							<p><strong>Last Audits</strong></p>
							<table class="table table-bordered table-responsive">
							<tr>
								<th>Date</th>
								<th>Answer</th>
							</tr>`;
                        audit_data_ex.forEach(function(element, index) {
                            audit_html += `<tr>
								<td>${element.created_at}</td>
								<td style='word-break: break-all;'>${element.answer}</td>
								</tr>`;
                        });
                        audit_html += `</table>`;
                        $(".last_audit_data").html(audit_html);
                    }

                    $(".infoModelData > div > .question-info").removeClass('question-info-critical');
                    if (is_critical == 1) {
                        $(".infoModelData > div > .question-info").addClass('question-info-critical');
                    }
                    if (data.fvf_main_field_info) {
                        $(".infoText").html(data.fvf_main_field_info);
                        $('.infoText').closest('li').show();
                    }
                    else {
                        $('.infoText').closest('li').hide();
                    }

                    if (data.fvf_main_field_info2) {
                        $(".infoText2").html(data.fvf_main_field_info2);
                        $('.infoText2').closest('li').show();
                    }
                    else {
                        $('.infoText2').closest('li').hide();
                    }

                    if (data.fvf_main_field_info3) {
                        $(".infoText3").html(data.fvf_main_field_info3);
                        $('.infoText3').closest('li').show();
                    }
                    else {
                        $('.infoText3').closest('li').hide();
                    }

                    if (data.fvf_main_field_info4) {
                        $(".infoText4").html(data.fvf_main_field_info4);
                        $('.infoText4').closest('li').show();
                    }
                    else {
                        $('.infoText4').closest('li').hide();
                    }

                    if (data.fvf_main_field_info5) {
                        $(".infoText5").html(data.fvf_main_field_info5);
                        $('.infoText5').closest('li').show();
                    }
                    else {
                        $('.infoText5').closest('li').hide();
                    }
                    //@gunjan@13072024- Add text color and checkbox flag condition for question info
                    // var jsonData = JSON.parse(data.is_question_json);
                    // if (data.fvf_main_field_info) {
                    //     //$(".infoText").html(data.fvf_main_field_info);
                    //     $(".infoText").html(data.fvf_main_field_info).css("color", jsonData.info1.color);
                    //     if (jsonData.info1.flag == '1') {
                    //         $('.infoText').closest('li').show();
                    //     } else {
                    //         $('.infoText').closest('li').hide(); // Ensure .infoText1 is shown if flag is not empty or null
                    //     }
                    // } else {
                    //     $('.infoText').closest('li').hide();
                    // }

                    // if (data.fvf_main_field_info2) {
                    //     //$(".infoText2").html(data.fvf_main_field_info2);
                    //     $(".infoText2").html(data.fvf_main_field_info2).css("color", jsonData.info2.color);
                    //     if (jsonData.info2.flag == '1') {
                    //         $('.infoText2').closest('li').show();
                    //     } else {
                    //         $('.infoText2').closest('li').hide(); // Ensure .infoText1 is shown if flag is not empty or null
                    //     }
                    // } else {
                    //     $('.infoText2').closest('li').hide();
                    // }

                    // if (data.fvf_main_field_info3) {
                    //     //$(".infoText3").html(data.fvf_main_field_info3);
                    //     $(".infoText3").html(data.fvf_main_field_info3).css("color", jsonData.info3.color);
                    //     if (jsonData.info3.flag == '1') {
                    //         $('.infoText3').closest('li').show();
                    //     } else {
                    //         $('.infoText3').closest('li').hide(); // Ensure .infoText1 is shown if flag is not empty or null
                    //     }
                    // } else {
                    //     $('.infoText3').closest('li').hide();
                    // }

                    // if (data.fvf_main_field_info4) {
                    //     //$(".infoText4").html(data.fvf_main_field_info4);
                    //     $(".infoText4").html(data.fvf_main_field_info4).css("color", jsonData.info4.color);
                    //     if (jsonData.info4.flag == '1') {
                    //         $('.infoText4').closest('li').show();
                    //     } else {
                    //         $('.infoText4').closest('li').hide(); // Ensure .infoText1 is shown if flag is not empty or null
                    //     }
                    // } else {
                    //     $('.infoText4').closest('li').hide();
                    // }

                    // if (data.fvf_main_field_info5) {
                    //     //$(".infoText5").html(data.fvf_main_field_info5);
                    //     $(".infoText5").html(data.fvf_main_field_info5).css("color", jsonData.info5.color);
                    //     if (jsonData.info5.flag == '1') {
                    //         $('.infoText5').closest('li').show();
                    //     } else {
                    //         $('.infoText5').closest('li').hide(); // Ensure .infoText1 is shown if flag is not empty or null
                    //     }
                    // } else {
                    //     $('.infoText5').closest('li').hide();
                    // }
                    //@end
                    $(".infoQuestion").html(data.fvf_main_field_name);
                    $(".infoQuestion").html(data.fvf_main_field_name);
                    $('#infoModel').modal('toggle');
                }
            });
        }
    });
</script>
<script type="text/javascript">
    function checkNumberRange(thisa, range_object,answerDivSelector='',numberCloneId='') {
        var current_val = $(thisa).val();
        $(thisa).attr('style', 'border-color:lightgray !important');
        
        //$(thisa).parent().parent().find('#AnswerRemarkDiv' + range_object.question_id).css('display', 'none'); //commented by @mitesh@16072024

        //NC trigger if out of range
        var thisnc = $(thisa).parent().find('.NCMarked' + range_object.question_id);
        var select_element = $(thisnc).parent().parent();
        var nc_value = select_element.find('#is_nc_marked_id' + range_object.question_id).val();
        if (nc_value == 1) {
            markAsNCchecked(thisnc, range_object.question_id);
        }
        //vipin@16Feb2023
        var is_remark_outrange = range_object.is_remark_outrange;
        var is_answer_remark = range_object.is_answer_remark;
        var is_answer_remark_required = range_object.is_answer_remark_required;
        var remarkdiv = $(thisa).parent().find('#AnswerRemarkDiv' + range_object.question_id).find('textarea');
        if (is_answer_remark_required != 1 && is_answer_remark == 1) {
            $(thisa).parent().parent().find('.AnswerRemarkAdd' + range_object.question_id).removeClass('active-icon');
            $(thisa).parent().parent().find('#AnswerRemarkDiv' + range_object.question_id).css('display', 'none');
            $(thisa).parent().parent().find('.AnswerRemarkAdd' + range_object.question_id).attr('onclick',
                "return answerRemarkClicked(this,'" + range_object.question_id + "',true)");
            remarkdiv.val('');
        }
        if (is_answer_remark_required != 1) {
            remarkdiv.removeAttr('required');
            $(thisa).parent().parent().find('#AnswerRemarkDiv' + range_object.question_id).css('display', 'none');
        }
        //end

        // Check if the value has more than 4 digits after the decimal point
        var parts = current_val?current_val.split('.'):[];
        if (parts.length > 1 && parts[1].length > 4) {
            $(thisa).val(parts[0] + '.' + parts[1].substr(0, 4)); // Limit to 4 digits after decimal
        }

        if (range_object.is_number_range && (current_val < range_object.number_min_range || current_val > range_object
                .number_max_range) && current_val != '') {
            if (is_remark_outrange == 1) {
                //vipin@10Jan2023
                $(thisa).parent().parent().find('.AnswerRemarkAdd' + range_object.question_id).addClass('active-icon');
                $(thisa).parent().parent().find('#AnswerRemarkDiv' + range_object.question_id).css('display', 'block');
                $(thisa).parent().parent().find('.AnswerRemarkAdd' + range_object.question_id).attr('onclick',
                    "return answerRemarkClicked(this,'" + range_object.question_id + "',false)");
                //end
                remarkdiv.attr('required', true);
            }
            $(thisa).attr('style', 'border-color:red !important');
            if(answerDivSelector)
            {
                $("div[data-id="+answerDivSelector+"][clone_id="+numberCloneId+"]").css('display', 'block');
            }

            // if(range_object.is_nc_flag){
            markAsNCchecked(thisnc, range_object.question_id); //NC trigger if out range

            // }
        }
    }

    /*
    // @mitesh@02072024-function commented as planned_value not exist in new api

    function checkNumberRangedata(thisa, range_object) {
        var current_val = $(thisa).val();
        if (current_val == "" || current_val == null) {
            $(thisa).attr('style', 'style="border-color:lightgray !important;background-color: #fff;');
            return true;
        }
        //NC trigger if out of range
        var thisnc = $(thisa).parent().find('.NCMarked' + range_object.question_id);
        var select_element = $(thisnc).parent().parent();
        var nc_value = select_element.find('#is_nc_marked_id' + range_object.question_id).val();
        var planned_value = range_object.planned_value;
        var displayIngreaterEqual = range_object.displayIngreaterEqual;
        var displayInlesserEqual = range_object.displayInlesserEqual;

        if (displayIngreaterEqual == 1 && displayInlesserEqual == 1) {
            alert("Cannot apply both conditions for auditing the specific question to raise nc");
            return 1;
        }

        if (nc_value == 1) {
            markAsNCchecked(thisnc, range_object.question_id);
        }

        if (displayIngreaterEqual == 1) {
            if (current_val >= planned_value) {
                $(thisa).attr('style', 'border-color:lightgray !important;background-color: #ff4242');
                if (range_object.is_nc_flag) {
                    markAsNCchecked(thisnc, range_object.question_id); //NC trigger if out range
                }
            } else {
                $(thisa).attr('style', 'border-color:lightgray !important;background-color: #25e525');
            }
        } else if (displayInlesserEqual == 1) {
            if (current_val <= planned_value) {
                $(thisa).attr('style', 'border-color:lightgray !important;background-color: #ff4242');
                if (range_object.is_nc_flag) {
                    markAsNCchecked(thisnc, range_object.question_id); //NC trigger if out range
                }
            } else {
                $(thisa).attr('style', 'border-color:lightgray !important;background-color: #25e525');
            }
        } else {
            $(thisa).attr('style', 'border-color:lightgray !important;background-color: #25e525');
        }
    }
    */
</script>

<script type="text/javascript">
    var cloneIdM = 0;

    function cloneMultiImageDiv(question_id) {
        var clone = $(".MultipleImageDiv" + question_id).last().clone();
        clone.find("input").val("");
        clone.find("img").attr("src", "");
        clone.appendTo('.multiImageClone' + question_id);
    }

    function cloneAnswerImageDiv(question_id) {
        var clone = $(".AnswerImageDiv" + question_id).last().clone();
        clone.find("input").val("");
        clone.find("img").attr("src", "");
        clone.appendTo('.answerImageClone' + question_id);
    }
</script>


<script type="text/javascript">
    var is_hide_submit_btn = '<?= $other_data->is_hide_submit_btn; ?>';

    function imgRadioClicked(thisa, id, enable_color_code_flag, is_color_flag, a) {
        var spanid = '#color_code_' + id + '_' + enable_color_code_flag + '_' + a;
        var colordata = 'outline: 2px solid ' + is_color_flag + ' !important';

        var colorvalchangeid = $("#colorvalchangeinfo").val();
        $("#colorvalchangeinfo").val(spanid);
        $(colorvalchangeid).attr('style', 'outline: 2px solid black !important');
        if ((enable_color_code_flag == '1') && ($(thisa).is(':checked'))) {
            console.log('hii');
            $(spanid).attr('style', 'outline: 2px solid black !important');
            // return 1;
        } else {
            $(spanid).attr('style', colordata);
            // return 1;
        }



        $(thisa).prev().attr('checked', true);
        var thisb = $(thisa).prev();
        radioOptionSelected(thisb, id, enable_color_code_flag, is_color_flag, a, is_option_remark_required);
        console.log("data");
        if (is_hide_submit_btn == 1) {
            submitAudit();
        }
    }

    function submitAudit() {
        $("#fvfAuditForm").submit();
    }
</script>

<script type="text/javascript">
    var fvf_main_field_id_is_dir = "<?= $fvf_main_field_id_is_dir; ?>";
    $(document).ready(function() {
        if (fvf_main_field_id_is_dir > 0) {
            //checkDirectoryImages();
            //setInterval(function(){checkDirectoryImages()}, 10000);
        }
        $('#monthInput').attr('required',true); //#M01@maulik@01072024 - add proxydate field as required in page load
    });

    function checkDirectoryImages() {
        var fvf_main_field_id = $(".fvf_main_field_id_class").val();
        var fvf_section_id = $(".fvf_section_id_class").val();
        var local_directory_path = $("#local_directory_path" + fvf_main_field_id).val();
        $.ajax({
            type: 'GET',
            url: site_url +
                "admin/form_via_form/webaudit/FormViaFormWebController/fnCheckDirectoryImages?is_open_url=<?= $is_open_url ?>",
            data: {
                local_directory_path: local_directory_path
            },
            dataType: "json",
            success: function(data) {
                var html_dir = "";
                data.forEach(function(img, index) {
                    var index_new = index + 1;
                    html_dir += `
				    <div class="col-md-3 mt-3" id="img-auto-div${index_new}${fvf_main_field_id}">
						<input type="hidden" id="answer_image_local${index_new}${fvf_main_field_id}" name="answer_image_local[${fvf_section_id}][0-0][${fvf_main_field_id}][]" value="${img.image_name}">
						<img src="${img.image_url}" width="200" height="200" style="border:2px solid grey;padding:5px;">
					</div>`;
                    /*<i class="fa fa-trash-o img-delete-icon" 
                    	onclick="deleteImgName(${index_new}${fvf_main_field_id})">
                    	</i>*/
                });
                $(".load-directory-images" + fvf_main_field_id).html(html_dir);
            }
        });
    }

    function deleteImgName(id) {
        $("#img-auto-div" + id).remove();
    }
</script>

<script type="text/javascript">
    var video_data;
    var canvas;
    var answer_type_img;
    //we don't need auto open camera #vipin@12may2023
    var image_question_id = '<?= $image_question_data->fvf_main_field_id; ?>';
    if (image_question_id) {
        fnStartCamera(null, image_question_id);
    }

    function fnStartCamera(thisa, question_id) {
        if (thisa == null) {
            $(".cameraDiv" + question_id).css("display", 'flex');
            $(".cameraView" + question_id).css("display", 'block');
            video = document.querySelector("#video" + question_id);
        } else {
            $(thisa).parent('div').parent('div').find(".cameraDiv" + question_id).css("display", 'flex');
            //vipin@12may2023
            $(thisa).parent('div').parent('div').find(".cameraView" + question_id).css("display", 'block');
            answer_type_img = $(thisa).attr("data-rel");
            video = $(thisa).parent('div').parent('div').find("#video" + question_id)[0];

        }

        var mediaDevices = navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false,
        }).then((stream) => {
            video.srcObject = stream;
            video.addEventListener("loadedmetadata", () => {
                video.play();
            });
            video_data = video;
        }).catch((error) => { // #vipin@23Apr2024 
            console.error('Error accessing camera:', error);
        });

        //.catch(alert);
        webcamthis = thisa;
    }

    function fnCapureImage(thisa, question_id, multi_imageupload_limit = null) {
        var photocanvas = document.getElementById("photocanvas");
        var canvas = document.querySelector("#capture" + question_id);
        var context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        var data_base64 = canvas.toDataURL('image/png');
        var image_asfile = convertBase64File(data_base64);

        var this_preview = $(thisa).parent('div').parent('div').find(".cameraImagePreview" + question_id);
        var currentImages = this_preview.children('div').length;

        // Check if capturing the image would exceed the limit
        if (multi_imageupload_limit !== null && multi_imageupload_limit > 1) {
            if (currentImages >= multi_imageupload_limit) {
                $('#multi_imageupload_limit').modal('toggle');
                $('.multi_imageupload_div').html(
                    `<h4><strong>Note : </strong>${multi_imageupload_limit} images are required to be upload</h4>`
                );
                return false;
            }
        }

        var image_name_div = $(thisa).parent('div').parent('div').parent('div').find("#audit_temp_image_id" + question_id);
        uploadFileCamera(image_asfile).done(function(value) {
            var data_return = JSON.parse(value);
            var old_names = image_name_div.val();
            var new_names = old_names != '' ? old_names + "," + data_return.audit_temp_image : data_return.audit_temp_image;
            image_name_div.val(new_names);

            var image_html = `<div>
            <i class="fa fa-close closeiconimage" 
            onclick='deleteCaptureImage(this,${question_id},${multi_imageupload_limit})' 
            rel="${data_return.audit_temp_image}"></i>
            <img src="${data_base64}" rel="${data_return.audit_temp_image}"
            style="margin-right:2px;border:1px solid grey;padding:3px;width:150px;">
            </div>`;
            this_preview.append(image_html);

            var inputElement = document.querySelector('#answer_file' + question_id);
            if (inputElement && inputElement.hasAttribute('required')) {
                inputElement.setAttribute('data-custom-validation11', 'true');
                inputElement.removeAttribute('required');
            }
        });
    }

    // function fnCapureImage(thisa, question_id, multi_imageupload_limit=null) {
    //     var photocanvas = document.getElementById("photocanvas");
    //     canvas = document.querySelector("#capture" + question_id);
    //     var context = canvas.getContext('2d');
    //     context.drawImage(video, 0, 0, canvas.width, canvas.height);
    //     var data_base64 = canvas.toDataURL('image/png');
    //     var image_asfile = convertBase64File(data_base64);
    //     // @Maulik 22-05-2024 show alert if captured image which is more then specilied upload limit
    //     var this_preview = $(thisa).parent('div').parent('div').find(".cameraImagePreview" + question_id);
    //     var currentImages = this_preview.children('div').length;

    //     // If the limit is defined and exceeded @Maulik 23-05-2024
    //     if (typeof multi_imageupload_limit !== 'undefined' && multi_imageupload_limit > 0) {
    //         if (currentImages >= multi_imageupload_limit) {
    //             $('#multi_imageupload_limit').modal('toggle');
    //             $('.multi_imageupload_div').html(
    //                 `<h4><strong>Note : </strong>${multi_imageupload_limit} images are required to be upload</h4>`);
    //             return false;
    //         }
    //     }
    //     // end 
    //     var image_name_div = $(thisa).parent('div').parent('div').parent('div').find("#audit_temp_image_id" + question_id);
    //     uploadFileCamera(image_asfile).done(function(value) {
    //         var data_return = JSON.parse(value);
    //         var old_names = image_name_div.val();
    //         var new_names = old_names != '' ? old_names + "," + data_return.audit_temp_image : data_return
    //             .audit_temp_image;
    //         image_name_div.val(new_names);
    //         var image_html = `<div>
    //     		<i class="fa fa-close closeiconimage" 
    // 	    	onclick='deleteCaptureImage(this,${question_id},${multi_imageupload_limit})' 
    // 	    	rel="${data_return.audit_temp_image}"></i>
    // 	    	<img src="${data_base64}" rel="${data_return.audit_temp_image}"
    // 	    	style="margin-right:2px;border:1px solid grey;padding:3px;width:150px;">
    //     		</div>`;
    //         this_preview.append(image_html);
    //         var inputElement = document.querySelector('#answer_file' + question_id);
    //         if (inputElement && inputElement.hasAttribute('required')) {
    //             inputElement.setAttribute('data-custom-validation11', 'true');
    //             inputElement.removeAttribute('required');
    //         }
    //     });
    //     /*end*/
    // }

    function deleteCaptureImage(thisa, question_id, multi_imageupload_limit) {
        // @Maulik 22-05-2024 show alert if delete captured image which is less then specilied upload limit
        // var this_preview = $(thisa).closest('.cameraImagePreview' + question_id);
        // var currentImages = this_preview.children('div').length - 1; // Subtracting 1 to consider the current image removal

        // if (multi_imageupload_limit > 0 && currentImages < multi_imageupload_limit) {
        //     $('#multi_imageupload_limit').modal('toggle');
        //     $('.multi_imageupload_div').html(
        //         `<h4><strong>Note : </strong>${multi_imageupload_limit} images are required to be upload</h4></h4>`);
        //     return false; // Prevent image removal
        // }
        // end

        // Proceed with image removal if the limit condition is not violated
        $(thisa).parent('div').remove();

        var image_name = $(thisa).attr('rel');
        var image_name_div = $('.cameraDiv' + question_id).parent('div').find("#audit_temp_image_id" + question_id);
        var old_names = image_name_div.val();
        var string_ar = old_names.split(',');
        var filteredArray = string_ar.filter(function(e) {
            return e !== image_name
        })
        var filterData = filteredArray.join(',');
        image_name_div.val(filterData);


        if (filterData == undefined || filterData == '') {
            var inputElement = document.querySelector('#answer_file' + question_id);
            if (inputElement && inputElement.hasAttribute('data-custom-validation11')) {
                inputElement.setAttribute('required', 'true');
                inputElement.removeAttribute('data-custom-validation11');
            }
        }
    }

    // function deleteCaptureImage(thisa, question_id) {
    //     $(thisa).parent('div').remove();
    //     var image_name = $(thisa).attr('rel');
    //     var image_name_div = $('.cameraDiv' + question_id).parent('div').find("#audit_temp_image_id" + question_id);
    //     var old_names = image_name_div.val();
    //     var string_ar = old_names.split(',');
    //     var filteredArray = string_ar.filter(function(e) {
    //         return e !== image_name
    //     })
    //     var filterData = filteredArray.join(',');
    //     image_name_div.val(filterData);
    //     if (filterData == undefined || filterData == '') {
    //         var inputElement = document.querySelector('#answer_file' + question_id);
    //         if (inputElement && inputElement.hasAttribute('data-custom-validation11')) {
    //             inputElement.setAttribute('required', 'true');
    //             inputElement.removeAttribute('data-custom-validation11');
    //         }
    //         // $("#answer_file"+question_id).find("[data-custom-validation11]").each(function() {
    //         // 	$(this).removeAttr("data-custom-validation11"); // remove the 'required' attribute
    //         // 	$(this).attr("required", "true"); // add a custom validation attribute
    //         // });
    //     }
    // }

    function uploadImageAjaxWebcam(data) {
        return $.ajax({
            url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            processData: false,
            contentType: false
        });
    }

    function convertBase64File(str) {
        var pos = str.indexOf(';base64,');
        var type = str.substring(5, pos);
        var b64 = str.substr(pos + 8);
        var imageContent = atob(b64);
        var buffer = new ArrayBuffer(imageContent.length);
        var view = new Uint8Array(buffer);
        for (var n = 0; n < imageContent.length; n++) {
            view[n] = imageContent.charCodeAt(n);
        }
        return new File([buffer], 'camera.png', {
            type: type
        });
    }

    function uploadFileCamera(image_asfile, question_id) {
        var data = new FormData();
        data.append('answer_image', image_asfile);
        data.append('csrf_token', $("#csrf_token_id").val());
        return uploadImageAjaxWebcam(data).done(function(value) {});
    }

    function closeCamera(thia, id) {
        myImages = [];
        video_data.srcObject.getTracks().forEach(function(track) {
            track.stop();
        });
        //Hide camera div section
        // $(".cameraDiv"+id).css('display','none');
        // to hide camera only #vipin@12may2023
        // $(".cameraView"+id).css('display','none');
        $(thia).parent('div').parent('div').find(".cameraView" + id).css('display', 'none');
        // cameraView
    }

    function isRemarkClear(thiselement, question_id,sectionKey='') {
        let selector = 'answer_remark' + question_id+'_'+sectionKey;
        $('textarea[data-id='+selector+']').val('');
    }
</script>
<script type="text/javascript">
    var is_hide_submit_btn = '<?= $other_data->is_hide_submit_btn; ?>';
    if (is_hide_submit_btn == 1) {
        $(function() {
            $('body').keydown(function(e) {
                e.preventDefault();
                if (e.altKey && e.keyCode == 78) { //alt + a
                    $("form#fvfAuditForm").submit();
                }
            });
        });
    }
</script>

<script type="text/javascript">
    <?php if ($is_range == '1') { ?>
        rangeslidervalue();
    <?php } ?>

    function rangeslidervalue(thisa) {
        $(thisa).addClass('slide_changed');
        $(thisa).trigger('keyup');
        // let qid = $(thisa).parents().find('.fvf_main_field_id_class').eq(1).val();
        let qid = $(thisa).attr('question-id'); // @Maulik@14062024
        var scoresar = $(".slide_changed").map(function() {
            return parseInt($(this).val());
        }).get();
        totalScoreGivenAr[qid] = scoresar.reduce((partialSum, a) => partialSum + a, 0);

        var totalar = $(".slide_changed").map(function() {
            return parseInt($(this).attr('data-slider-max'));
        }).get();
        totalScoreAr[qid] = totalar.reduce((partialSum, a) => partialSum + a, 0);
        calculateTotalScoreValue();
    }

    //@kiran@14-6-2023&&23102023 Dynamic caluculation of Scoring and Radio type
    var totalScoreSum = 0;
    calculateTotalScore();

    function calculateTotalScore() { //@kiran@23102023
        const elements = document.querySelectorAll('[data-slider-max], [maxqnum]');
        let totalSum = 0;
        let element_name = '';
        elements.forEach(element => {
            const dataSliderMaxValue = parseFloat(element.getAttribute('data-slider-max'));
            const maxqnumValue = parseFloat(element.getAttribute('maxqnum'));
            const elementnameValue = element.getAttribute('name');
            // Check if the values are not NaN and add them to the totalSum
            if (elementnameValue != element_name) {
                if (!isNaN(dataSliderMaxValue)) {
                    totalSum += dataSliderMaxValue;
                }
                if (!isNaN(maxqnumValue)) {
                    totalSum += maxqnumValue;
                }
            }
            element_name = elementnameValue;
        });
        totalScoreSum = totalSum;
        calculateTotalScoreValue();
    }

    function calculateTotalScoreValue() {
        //let totalScoreSum = totalScoreAr.reduce((sum, current) => sum + current, 0);
        let totalScoreGivenSum = totalScoreGivenAr.reduce((sum, current) => sum + current, 0);
        let totalPerc = totalScoreSum != 0 ? ((totalScoreGivenSum / totalScoreSum) * 100).toFixed(2) : '0';
        let totalScore = totalScoreGivenSum + '/' + totalScoreSum + '(' + totalPerc + '%)';
        $("#totalscorevalue").text(totalScore);
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjs/11.1.0/math.js"></script>
<script type="text/javascript">
    function checkFormValidation(thiselement, range_object,validation_fields=null,answerDivSelector='') {
        let numberCloneId = thiselement?thiselement.getAttribute('clone_id'):'';
        checkNumberRange(thiselement, range_object,answerDivSelector,numberCloneId);
        var fields_array = validation_fields?JSON.parse(validation_fields):JSON.parse('<?= json_encode($validation_fields) ?>');
        if(!fields_array)
        {
            return false;
        }
        for (let i = 0; i < fields_array.length; i++) {
            var isAllValueFilled = true;
            for (let key in fields_array[i]) {
                var formula = $("#numberidv" + key).attr("esg_answer_formula");
                if (fields_array[i].hasOwnProperty(key)) {
                    const values = fields_array[i][key];
                    values.forEach(function(element) {
                        var fieldInputValue = parseFloat($("#numberidv" + element).val());
                        if (isNaN(fieldInputValue)) {
                            isAllValueFilled = false;
                            $("#numberidv" + key).val('');
                        } else {
                            formula = formula.split(element).join(fieldInputValue);
                        }

                    })
                }
                if (isAllValueFilled) {
                    formula = formula.split('{').join('(');
                    formula = formula.split('}').join(')');
                    const result = math.evaluate(formula);
                    $("#numberidv" + key).val(result);


                    // var current_val = $(thisa).val();
                    $("#numberidv" + key).attr('style', 'border-color:lightgray !important');

                    //NC trigger if out of range
                    var thisnc = $("#numberidv" + key).parent().find('.NCMarked' + key);
                    var select_element = $(thisnc).parent().parent();
                    var nc_value = select_element.find('#is_nc_marked_id' + key).val();
                    if (nc_value == 1) {
                        markAsNCchecked(thisnc, key);
                    }
                    var number_min_range = $("#numberidv" + key).attr("number_min_range");
                    var number_max_range = $("#numberidv" + key).attr("number_max_range");
                    if (number_max_range >
                        0.0000
                    ) { //@kiran@6052024 - Bug :- In the formula validation, if we don't define range in the number answer type then it's considered as out of range (NC) Question.
                        if (result < number_min_range || result > number_max_range) {
                            $("#numberidv" + key).attr('style', 'border-color:red !important');
                            markAsNCchecked(thisnc, key); //NC trigger if out range
                        }
                    }
                }
            }

        }
    }
</script>



<script type="text/javascript">
    function markAsNcType(thiselement, question_id, type) {

        var select_element = $(thiselement).parent().parent();
        $("#markAsNcTypeFirst" + question_id).css("background", 'lightgrey');
        $("#markAsNcTypeSecond" + question_id).css("background", 'lightgrey');
        $("#markAsNcTypeThird" + question_id).css("background", 'lightgrey');
        $("#markAsNcTypeFourth" + question_id).css("background", 'lightgrey');
        if (type == 1) {
            $("#markAsNcTypeFirst" + question_id).css("background", '#ffc107');
            $("#marked_nc_type" + question_id).val(type);
        } else if (type == 2) {
            $("#markAsNcTypeSecond" + question_id).css("background", '#ffc107');
            $("#marked_nc_type" + question_id).val(type);
        } else if (type == 3) {
            $("#markAsNcTypeThird" + question_id).css("background", '#ffc107');
            $("#marked_nc_type" + question_id).val(type);
        } else if (type == 4) {
            $("#markAsNcTypeFourth" + question_id).css("background", '#ffc107');
            $("#marked_nc_type" + question_id).val(type);
        }
    }


    // //add by vipin#28April2023
    // <?php foreach ($dropdown_id as $value) { ?>
    // 	var drop = "<?php echo  '#' . $value; ?>";
    // 	$(drop).select2();
    // 	<?php } ?>

    $('.select2removed').select2();
</script>

<script type="text/javascript">
    /*@kiran@08012024 - ExternalApi answer type api functions*/
    function fetchExternalApiData(thisa, question_id) {
        let answer = $(`#externalApiAnswer${question_id}`).val();
        if (!answer) {
            return false;
        }
        $.ajax({
            url: site_url + "admin/form_via_form/webaudit/FormViaFormWebController/getExternalApiData",
            type: "GET",
            data: {
                question_id: question_id,
                answer: answer
            },
            success: function(res) {
                let dataview_div = $(`.external_apidata${question_id}`);
                var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
                if (!res) {
                    dataview_div.html('Something went wrong with api');
                } else {
                    res.forEach(function(value, index) {
                        for (var key in value) {
                            htmlappend += "<p><strong>" + key + "</strong> : " + value[key] + "</p>";
                        }
                        htmlappend += "<hr>";
                    });
                }
                htmlappend += "</div>";
                dataview_div.html(htmlappend);
            }
        });
    }
    /*End*/
</script>






<script type="text/javascript">
    // to calculate min max and avg on bluetooth,range,number,radio
    var minValue;
    var maxValue;
    var avgValue;

    function updateObjectValuesToTrue(obj) {
        for (var key in obj) {
          if (obj.hasOwnProperty(key)) {
            obj[key] = true;
          }
        }
      }

    $(document).ready(function() {
        $("#draftBtn").click(function() {
            //SaveAsDraft click event
            updateObjectValuesToTrue(sliderInteracted);
            console.log(sliderInteracted);
            $("form#fvfAuditForm input[name=is_draft]").val(1);
            $("form#fvfAuditForm .required_input").removeAttr("required");
            isDraftClicked = true;
            //$(this).attr("disabled",true);
            $("form#fvfAuditForm").submit();
        });

        $("#submitBtn").click(function(){
            $("form#fvfAuditForm input[name=is_draft]").val("");
        });

        $('form :input').on('change keyup', function(event) {
            inputValues = [];
            $('[id*="vrange_slider"]').each(function() {
                if ($(this).hasClass('slide_changed')) {
                    inputValues.push(parseInt($(this).val()));
                }
            });
            $('[id*="numberidv"]').each(function() {
                var num = $(this).val();
                if (!isNaN(parseInt(num)) && parseInt(num) == num) {
                    inputValues.push(parseInt(num));
                }
            });

            $('[id*="bluetooth"]').each(function() {
                var num = $(this).val();
                if (!isNaN(parseInt(num)) && parseInt(num) == num) {
                    inputValues.push(parseInt(num));
                }
            });

            $('[class*="radioId"]').each(function() {
                if ($(this).prop('checked')) {
                    var num = $(this).attr('radiovalue');
                    if (!isNaN(parseInt(num)) && parseInt(num) == num) {
                        inputValues.push(parseInt(num));
                    }
                }
            });
            minValue = 0;
            maxValue = 0;
            avgValue = 0;
            if (inputValues.length > 0) {
                var minValue = Math.min.apply(null, inputValues);
                var maxValue = Math.max.apply(null, inputValues);
                var sum = inputValues.reduce((acc, val) => acc + val, 0);
                var avgValue = sum / inputValues.length;
                avgValue = Number.isInteger(avgValue) ? avgValue : avgValue.toFixed(2);
            }
            $('#minValue').html(minValue);
            $('#maxValue').html(maxValue);
            $('#avgValue').html(avgValue);
        });

        // Separate event listener for select elements
        // $('form select').on('change', function(event) {
        //     // alert('kkkkkkkkkkkkkkkkkk')
        //     inputValues = [];
        //     $('[class*="dropdownId"]').each(function() {
        //         // alert(123)
        //         var num = $(this).attr('dropdownvalue');
        //         if (!isNaN(parseInt(num)) && parseInt(num) == num) {
        //             inputValues.push(parseInt(num));
        //         }
        //         minValue = 0;
        //         maxValue = 0;
        //         avgValue = 0;
        //         if (inputValues.length > 0) {
        //             var minValue = Math.min.apply(null, inputValues);
        //             var maxValue = Math.max.apply(null, inputValues);
        //             var sum = inputValues.reduce((acc, val) => acc + val, 0);
        //             var avgValue = sum / inputValues.length;
        //             avgValue = Number.isInteger(avgValue) ? avgValue : avgValue.toFixed(2);
        //         }
        //         $('#minValue').html(minValue);
        //         $('#maxValue').html(maxValue);
        //         $('#avgValue').html(avgValue);
        //     });

        // });
        
    });
</script>
<script type="text/javascript">
    function autoResize(thiselement, question_id) {
        thiselement.style.height = 'auto'; // Reset the height to auto
        thiselement.style.height = thiselement.scrollHeight + 'px'; // Set the height based on the content
        var thisnc = $(thiselement).parent().find('.NCMarked' + question_id);
        var select_element = $(thisnc).parent().parent();
        var nc_value = select_element.find('#is_nc_marked_id' + question_id).val();
        if (nc_value == 1) {
            markAsNCchecked(thisnc, question_id);
        }
    }
</script>

<!-- Code for go back @mitesh@07082024 -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Function to get the current URL
        function getCurrentUrl() {
            return window.location.href;
        }

        // Get the current URL
        const currentUrl = getCurrentUrl();

        // Get the previous URL from local storage
        const previousUrl = localStorage.getItem('previousUrl');

        // Store the current URL in local storage for future use
        localStorage.setItem('previousUrl', currentUrl);

        // Function to handle back navigation
        function handleBackNavigation() {
            let isCloneIcon = '<?= ((isset($_GET['is_clone_icon']) && $_GET['is_clone_icon']))?1:0?>';

            if (isCloneIcon == 1) {//@mitesh@06092024 -- if audit form open from audit list (Activity Tab-My Submission), then redirect back it to same 
                window.location.href = "<?=site_url('admin/web/formviaform/main/auditedforms')?>";
            }

            if (previousUrl && previousUrl !== currentUrl) {
                window.history.go(-1);
            }
            else if (previousUrl && previousUrl == currentUrl) {//@kiran@13082024 - Redirect back to previous url
                window.history.go(-1);
            } 
            else {
                window.location.href = "<?=site_url('admin/web/formviaform/main/formlist')?>";
            }
        }
        // Attach the function to a button or call it directly
        document.getElementById('confirmExit').addEventListener('click', handleBackNavigation);
    });
</script>
<!-- End of Code for go back @mitesh@07082024 -->

<script type="text/javascript">
    // @Maulik@11062024
        // function cloneNumberValue(question_id) {
        //     //vipin@02May2023
        //     var clone = $(".answer_number_field_" + question_id).first().clone().val('');
        //     var removeButton = ('<i style="float: left;cursor: pointer;"  class="fa fa-close ml-3 remove_textbox"></i>');
        //     // clone.find("input").val("");
        //     clone.appendTo('#AnswerNumberFieldDiv' + question_id);
        //     // @Maulik@11062024 - Number value aplha numeric validation
        //     var numberType = clone.data('number-type');
        //     if (numberType == 2) {
        //         clone.attr('type', 'text');
        //         setAlphanumericValidation(clone);
        //     }
        // }
        function cloneNumberValue(thiselement=null,question_id,value="",cloneId="") {
            if(!cloneId && thiselement)
            {
                cloneId = thiselement.getAttribute('clone_id');
            }
            // Clone the first input field and clear its value
            var clone = $(".answer_number_field_" + question_id+"[clone_id='"+cloneId+"']").first().clone().val(value);
            
            // Create a remove button
            var removeButton = $('<i style="float: left; cursor: pointer;transform: scale(1.3);top: 15px;position: relative;" class="fa fa-close ml-3 remove_textbox"></i>');
            
            // Create a wrapper div for the cloned input and remove button
            var wrapperDiv = $('<div class="input-group mb-2 number_value_add_more"></div>');
            
            // Append the cloned input and remove button to the wrapper div
            wrapperDiv.append(clone).append(removeButton);
            
            // Append the wrapper div to the container
            $('.AnswerNumberFieldDiv' + question_id +"[clone_id='"+cloneId+"']").append(wrapperDiv);

            // Number value alpha-numeric validation
            var numberType = clone.data('number-type');
            if (numberType == 2) {
                clone.attr('type', 'text');
            }

            // Attach click event to the remove button
            removeButton.on('click', function() {
                wrapperDiv.remove();
            });
        }

        // Apply alphanumeric validation to existing input fields
        $('.relationalQuesAnswer .number_value_field').each(function() {
            var numberType = $(this).data('number-type');
            if (numberType == 2) {
                $(this).attr('type', 'text');
            }
        })
    // end
</script>
<!-- #Maulik@18062024 - dynamic variable -->
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
    var dynamicVariables = {
        module_id: <?= json_encode(isset($module_id) ? $module_id : ''); ?>,
        form_id: <?= json_encode(isset($other_data->fvf_main_form_id) ? $other_data->fvf_main_form_id : ''); ?>,
        audit_id: <?= json_encode(isset($linked_mainaudit_id) ? $linked_mainaudit_id : ''); ?>,
        nc_id: <?= json_encode(isset($nc_id) ? $nc_id : ''); ?>,
        // #M0407@maulik@04072024 - add section id dynamic
        section_id: <?= json_encode(isset($sectionlist) ? $sectionlist[0]->fvf_section_id : ''); ?>
    };

    replaceDynamicVariable(dynamicVariables);
	
</script>
<!-- #M0307@maulik@03072024 - call api url in background and redirect same url and show sweet alert -->

<!-- Added by @mitesh@24072024 -->
<script src="<?=site_url();?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script> 

<script>
    $(document).ready(function() {
        //@mitesh@24072024-To show draft message alert if draft exist
        <?php
        if($other_data->is_draft_alert == 1)
        {
            ?>
            Swal.fire({
                title: '<?=$other_data->is_draft_message?>',
                // icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes!',
                cancelButtonText: 'No, Go to Draft List',
                allowOutsideClick: false,  // This prevents closing the modal on outside click
                }).then((result) => {
                    if (!result.isConfirmed) {
                        window.location.href="<?=site_url();?>admin/web/formviaform/main/auditedforms?is_draft=1";
                    }
                });
            <?php
        }    
        ?>
        //end@mitesh@24072024-To show draft message alert if draft exist

        $('.api-button').click(function() {
            var url = $(this).data('url');
            callAPI(url); // function for calling api url in background
        });
    });
</script>
<!-- end#M0307@maulik -->