<?php
$this->load->view("layout/header");
$is_show = 1;
$redirect_url = $this->input->get('redirect'); // @maulik@23092024- ##backURL
if ($mainform_data->is_secondary == 1) {
    $is_show = 0;
}
?>
<style type="text/css">
    .section_btns {
        text-align: left;
        font-size: 16px;
        /*        width: 90%;*/
        width: 87%;
    }

    .section-name-button {
        margin-top: 2.2rem;
    }
    /* @gunjan@25062024-css added to fix sidebar menus */
    .m-aside-menu .m-menu__nav > .m-menu__item > .m-menu__link > .m-menu__link-text {
        display: block;
        /* margin-top: -1.25rem; @maulik@06012025 ## commented because of mismatching issue with workflow listing screen */ 
        text-align: center;
        font-weight: 400;
    }

    .m-aside-menu .m-menu__nav > .m-menu__item > .m-menu__link {
        display: block;
        position: relative;
        text-align: center;
        /* height: 82px; @maulik@06012025 ## commented because of mismatching issue with workflow listing screen */
        padding: 1.25rem 1rem;
    }
    .m-portlet{
        margin-bottom: 0px!important;
    }
</style>
<?php $this->load->view("layout/flash_messages"); ?>
<div class="m-content">
    <h4 style="text-align: center;color: darkblue;"><?= $form_data->fvf_main_form_name; ?></h4>
    <!-- <a href="<?= site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id; ?>" class="btn btn-secondary mb-2 ml-0">BACK</a> -->
    <!-- @maulik@23092024- ##backURL -->
    <a href="<?= $redirect_url ? urldecode($redirect_url) : site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id; ?>" class="btn btn-secondary mb-2 ml-0">BACK</a>

    <?php
    if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [13])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70,71]))) && ($workflowApproveStatus != 1 && $workflowApproveStatus != 2) && ($auditCount>0 || $mainFormAuditCount>0))#1 = Accepted, 2 = Rejected,70 and 71 for QA and 13 for Hero = NPD PQCS Vendor only
    {
    ?>
        <!-- @mitesh@14042025#DeletePQCSWorkFlow -->
        <a onclick="showSweetAlert('<?=site_url('admin/formviaform/main/pqcs/delete/'.base64_encode($fvf_main_form_id))?>')" href="javascript:void(0)" class="btn btn-danger float-right delete-pqcs">
            Delete
        </a>
    <?php
    }
    else if(((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [2])) || (($_SERVER['HTTP_HOST'] == 'devn.dfos.co' && $module_id == 1540)) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) && ($workflowApproveStatus != 1 && $workflowApproveStatus != 2) && ($auditCount>0 || $mainFormAuditCount>0))#1 = Accepted, 2 = Rejected,70 and 71 for QA and 13 for Hero = NPD PQCS Vendor only
    {
        //@mitesh@05022026#AllowScpUserToUploadPQCSExcel
        if($isScpUser || $isScp2User)
        {
    ?>
        <!-- @mitesh@14042025#DeletePQCSWorkFlow -->
        <a onclick="showSweetAlert('<?=site_url('admin/formviaform/main/pqcs/delete/'.base64_encode($fvf_main_form_id))?>')" href="javascript:void(0)" class="btn btn-danger float-right delete-pqcs">
            Delete PQCS
        </a>
    <?php
        }
    }
    ?>
    <!--  create section -->
    
    <?php
    if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [13])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) // 70 and 71 for QA and 13 for Hero url
    {
    ?>
    <!-- ndp pqcs show-->
       <div class="row " style="padding-top: 19px;display:block;">
            <div class="col-md-12">
                <div class="m-portlet m-portlet--tab bg-white">
                    <!--@gunjan@17102024-NDP PQCS excel file upload --> 
                    <form id="ndpPqcs" class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none";  } ?>" method="post" enctype="multipart/form-data">
                    <!-- <form class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none"; } ?>" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS" enctype="multipart/form-data"> -->
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                        <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                            <div class="form-group m-form__group col-md-7">
                                <label for="NDP PQCS Excel Upload">NPD PQCS1</label>
                                <input class="form-control" type="file" value="" name="ndp_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                            </div>
                            <div class="form-group col-md-5  pl-0 pr-0" style="margin-top:30px;">
                                <button type="Submit" class="btn btn-success" onclick>
                                    Upload
                                </button>
                                <!-- <a href="https://devn.dfos.co/app/sample_csv/PQCS.xlsx" class="btn btn-secondary" download> -->
                                <a href="<?= site_url(); ?>sample_csv/PQCS_Upload_Excel_Template.xlsx" class="btn btn-secondary" download>
                                    Sample File
                                </a> 
                            </div>
                            <div id="progressPqcsNdp" style="width: 0%; background-color: #00a963; color: white; padding: 5px;display:none;margin:0px 29px 0px;"></div>
                        </div>
                    </form>
                    
                    <div class="m-portlet__body row" style="padding: 21px 0px 21px 35px; display:<?php if($auditCount>0){ echo "block";} else{ echo "none"; } ?>"> 
                    <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                            <div class="form-group m-form__group col-md-7">
                                <label for="NDP PQCS Excel Upload">NPD PQCS1</label><br>
                                <a href="<?=$staticReports['npd_pqcs1'];?>" target="_blank" class="btn btn-success" >
                                    Report
                                </a> 
                            </div>
                        </div>
                    </div>
                

                    <!--@end-->
                </div>
            </div>
        </div>

        <!-- NPD pqcs 2 show-->
        <div class="row" style="padding-top: 19px;display:block">
            <div class="col-md-12">
                <div class="m-portlet m-portlet--tab bg-white">
                <form id="npdpqcs2" class="m-form m-form--fit m-form--label-align-right" method="post" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>">
                    <!-- <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/process-excel" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>"> -->
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                        <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                            <div class="form-group m-form__group col-md-7">
                                <label for="PQCS Excel Upload">NPD PQCS2</label>
                                <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                            </div>
                            <div class="form-group col-md-5  pl-0 pr-0" style="margin-top:30px;">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                                <!-- <a href="<?= site_url(); ?>sample_csv/PQCS-Excel-Format.xlsx" class="btn btn-secondary" download> -->
                                <a href="<?= site_url(); ?>sample_csv/PQCS_Upload_Excel_Template.xlsx" class="btn btn-secondary" download>
                                    Sample File
                                </a>
                            </div>
                            <div id="progressPqcs2npd" style="width: 0%; background-color: #00a963; color: white; padding: 5px;display:none;margin:0px 29px 0px;"></div>
                        </div>
                    </form>
                    
                    <div class="m-portlet__body row" style="padding: 21px 0px 21px 35px;display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>" > 
                    <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                            <div class="form-group m-form__group col-md-7">
                                <label for="PQCS2 Excel Upload">NPD PQCS2</label><br>
                                <!-- <a href="https://xreport.dfos.co/reporting/site/site1/reports/72c90106-ccaa-4ef4-bb09-8f0646f8845e/Hero_moto_corp/PQCS_2_Satyam_Auto?showmyreports=1&detail=<?=$fvf_main_form_id;  ?>" class="btn btn-success" download> -->
                                <!-- <a href="https://dfos.azurewebsites.net/dfos/admin/bold-report/view?reporturl=https://xreport.dfos.co/reporting/site/site1/reports/45edff10-e12c-455b-9363-c840b1ee1ae9/Hero_moto_corp/NPD%20PQCS%202%20Live?detail=<?=$fvf_main_form_id;  ?>" target="_blank" class="btn btn-success" > -->
                                <a href="<?=$staticReports['npd_pqcs2'];?>" target="_blank" class="btn btn-success" >
                                    Report
                                </a> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php // } ?>
    <!-- @maulik@07102024 -- Add if else condition -->
    <!-- @maulik@22102024 -- ## add in_array -->
    <?php
    } else if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [2])) || (($_SERVER['HTTP_HOST'] == 'devn.dfos.co' && $module_id == 1540)) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) // 70 and 71 for QA and 2 for Hero url
    {
    ?>
        <?php
        //@mitesh@05022026#AllowScpUserToUploadPQCSExcel
        if($isScpUser)
        {
        ?>
            <!-- pqcs 1 show-->
            <div class="row" style="padding-top: 19px;display:block">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab bg-white">
                        <!--@gunjan@15062024-PQCS2 excel file upload --> 
                        <form id="upload_form" class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none";  } ?>" method="post" enctype="multipart/form-data">
                        <!-- <form class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none"; } ?>" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS" enctype="multipart/form-data"> -->
                            <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <input type="hidden" name="fvf_main_form_name" value="<?= $form_data->fvf_main_form_name; ?>">
                            <input type="hidden" name="file_type" value="PQCS1">
                            <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                <div class="form-group m-form__group col-md-7">
                                    <label for="PQCS2 Excel Upload">PQCS1</label>
                                    <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                                </div>
                                <div class="form-group col-md-5  pl-0 pr-0" style="margin-top:30px;">
                                    <button type="Submit" class="btn btn-success" onclick>
                                        Upload
                                    </button>
                                    <a href="<?= site_url(); ?>sample_csv/PQCS_Upload_Excel_Template.xlsx" class="btn btn-secondary" download>
                                        Sample File
                                    </a> 
                                </div>
                                <div id="progress" style="width: 0%; background-color: #00a963; color: white; padding: 5px;display:none;margin:0px 29px 0px;"></div>
                            </div>
                        </form>
                        
                        <div class="m-portlet__body row" style="padding: 21px 0px 21px 35px; display:<?php if($auditCount>0){ echo "block";} else{ echo "none"; } ?>"> 
                            <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                <div class="form-group m-form__group col-md-7">
                                    <label for="PQCS2 Excel Upload">PQCS1</label><br>
                                    <a href="<?=$staticReports['hero_pqcs1_sample'];?>" target="_blank" class="btn btn-success pqcs1_report" >
                                        Report
                                    </a>
                                    <?php
                                        $file_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx";
                                        if (file_exists($file_path)) {
                                            $file_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx");
                                            ?>
                                            <a class="btn btn-primary" target="_blank" href="<?= $file_url ?>">Download</a>
                                            <?php
                                        }
                                    ?>
                                    <?php
                                    if(!$processFlowDiagramUploaded)
                                    {
                                        ?>
                                        <a href="<?=$pqcs1_url?>" class="btn btn-warning">Click here to upload Process Flow Diagram</a>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <!--@end-->
                    </div>
                </div>
            </div>

            <!-- pqcs 2 show-->
            <div class="row" style="padding-top: 19px;display:<?php if($auditCount>0 && $processFlowDiagramUploaded) { echo "block";} else{ echo "none"; } ?>">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab bg-white">
                    <form id="pqcs2" class="m-form m-form--fit m-form--label-align-right" method="post" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>">
                        <!-- <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/process-excel" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>"> -->
                            <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <input type="hidden" name="fvf_main_form_name" value="<?= $form_data->fvf_main_form_name; ?>">
                            <input type="hidden" name="file_type" value="PQCS2">
                            <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                <div class="form-group m-form__group col-md-7">
                                    <label for="PQCS Excel Upload">PQCS2</label>
                                    <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                                </div>
                                <div class="form-group col-md-5  pl-0 pr-0" style="margin-top:30px;">
                                    <button type="Submit" class="btn btn-success">
                                        Upload
                                    </button>
                                    <!-- <a href="<?= site_url(); ?>sample_csv/PQCS-Excel-Format.xlsx" class="btn btn-secondary" download> -->
                                    <a href="<?= site_url(); ?>sample_csv/PQCS_Upload_Excel_Template.xlsx" class="btn btn-secondary" download>
                                        Sample File
                                    </a>
                                </div>
                                <div id="progressPqcs2" style="width: 0%; background-color: #00a963; color: white; padding: 5px;display:none;margin:0px 29px 0px;"></div>
                            </div>
                        </form>
                        
                        <div class="m-portlet__body row" style="padding: 21px 0px 21px 35px;display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>" > 
                        <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                <div class="form-group m-form__group col-md-7">
                                    <label for="PQCS2 Excel Upload">PQCS2</label><br>
                                    <a href="<?=$staticReports['PQCS_2_Satyam_Auto'];?>" target="_blank" class="btn btn-success pqcs2_report" >
                                        Report
                                    </a>
                                    <?php 
                                        $file2_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx";
                                        if (file_exists($file2_path)) {
                                            $file2_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx");
                                            echo '<a class="btn btn-primary" target="_blank" href="' . $file2_url . '">Download</a>';
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            if(isset($staticReports['pqcs_combined_report']) && $department == "HMCL") { ?>
            <div class="row" style="padding-top: 19px;display:block">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab bg-white">
                        <div class="m-portlet__body row" style="padding: 21px 0px 21px 35px;display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>" > 
                            <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                <div class="form-group m-form__group col-md-7">
                                    <!-- <label for="">Combined Report</label><br> -->
                                    <a href="<?=$staticReports['pqcs_combined_report'];?>" target="_blank" class="btn btn-success" >
                                    Combined Report
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>

            <div class="row pqcs_confirmation" style="padding-top: 19px;display:none">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab bg-white">
                        <div class="m-portlet__body row" style="padding: 0px 0px 21px 4%;display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>" > 
                            <div class="m-portlet__body row"> 
                                <?php
                                if(!$form_data->pqcs_confirmation){
                                ?>
                                <form id="pqcsForm" action="<?= site_url('admin/form_via_form/main/pqcs/confirmation'); ?>" method="post">
        
                                    <div class="mb-3 col-md-12">
                                        
                                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id ?>">

                                        <div class="form-check">
                                            <input class="form-check-input"
                                                type="checkbox"
                                                id="pqcs_confirmation"
                                                name="pqcs_confirmation"
                                                value="1"
                                                required>
                                            <label class="form-check-label" for="pqcs_confirmation">
                                                Select the checkbox to confirm that the reports have been confirmed and verified.
                                            </label>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-3">
                                        Confirm
                                    </button>
                                </form>

                                <?php
                                }
                                else
                                {
                                    ?>
                                    <div class="form-group m-form__group">
                                        <i class="fa fa-check-circle me-2 text-success"></i>
                                        <strong>PQCS is confirmed and verified</strong>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            if($form_data->pqcs_confirmation)
            {
            ?>
            <div class="row" style="padding-top: 19px;">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab bg-white">
                        <div class="m-portlet__body row" style="padding: 0px 0px 21px 4%;"> 
                            <div class="m-portlet__body row"> 
                                <div class="form-group m-form__group">
                                    <i class="fa fa-check-circle me-2 text-success"></i>
                                    <strong>PQCS is confirmed and verified</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- //@mitesh@16032026#PQCSLinkage -->
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab bg-white">
                        <div class="" style="padding: 0px 0px 21px 4%;"> 
                            <div class=""> 
                                <form action="<?=site_url('admin/pqcs/save-linkage')?>" method="post" id="pqcs_linkage_form">
                                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id ?>">
                                    <div class="form-group">
                                        <label for="">Link PQCS (Select the form where the part number is similar and the PQCS1 and PQCS2 Excel files are the same)</label>
                                        <select name="link_pqcs[]" id="link_pqcs" class="form-control select2" style="width: 100%;" multiple>
                                            <?php foreach($link_pqcs as $lp){ 
                                                $label = $lp->fvf_main_form_id.' - '.$lp->fvf_main_form_name;
                                                $subLabel = '';
                                                if($lp->pqcs1_uploaded && $lp->pqcs2_uploaded)
                                                {
                                                    $subLabel .= "PQCS 1 & 2 uploaded";
                                                }
                                                else if($lp->pqcs1_uploaded)
                                                {
                                                    $subLabel .= "Only PQCS 1 uploaded";
                                                }
                                                else if($lp->pqcs2_uploaded)
                                                {
                                                    $subLabel .= "Only PQCS 2 uploaded";
                                                }
                                                
                                                if($lp->workflow_approve_status == 13 && $lp->pqcs_linked_with)
                                                {
                                                    $subLabel .= $subLabel ? " | " : "";
                                                    $subLabel .= "PQCS is Linked with ".$lp->pqcs_linked_with." - ".$lp->pqcs_linked_form_name;
                                                }

                                                $statusLabel = "";
                                                if($lp->workflow_approve_status == 0)
                                                {
                                                    $statusLabel = "Pending";
                                                }
                                                else if($lp->workflow_approve_status == 1)
                                                {
                                                    $statusLabel = "Accepted";
                                                }
                                                else if($lp->workflow_approve_status == 2)
                                                {
                                                    $statusLabel = "Rejected";
                                                }
                                                else if($lp->workflow_approve_status == 3)
                                                {
                                                    $statusLabel = "Draft";
                                                }
                                                else if($lp->workflow_approve_status == 4)
                                                {
                                                    $statusLabel = "Sent for Acceptance";
                                                }
                                                else if($lp->workflow_approve_status == 5)
                                                {
                                                    $statusLabel = "Pending at HMCL Approver";
                                                }
                                                else if($lp->workflow_approve_status == 6)
                                                {
                                                    $statusLabel = "Pending at Approver 2";
                                                }
                                                else if($lp->workflow_approve_status == 7)
                                                {
                                                    $statusLabel = "Master File";
                                                }
                                                else if($lp->workflow_approve_status == 8)
                                                {
                                                    $statusLabel = "Hidden";
                                                }
                                                else if($lp->workflow_approve_status == 9)
                                                {
                                                    $statusLabel = "NPD Master";
                                                }
                                                else if($lp->workflow_approve_status == 10)
                                                {
                                                    $statusLabel = "NPD Draft";
                                                }
                                                else if($lp->workflow_approve_status == 11)
                                                {
                                                    $statusLabel = "NPD QAV";
                                                }
                                                else if($lp->workflow_approve_status == 12)
                                                {
                                                    $statusLabel = "Cloned From Library";
                                                }
                                                else if($lp->workflow_approve_status == 13)
                                                {
                                                    $statusLabel = "Linked";
                                                }
                                                else if($lp->workflow_approve_status == 14)
                                                {
                                                    $statusLabel = "Hold";
                                                }

                                                $label .= " (".$statusLabel.")";

                                                if($subLabel)
                                                {
                                                    $label .= " (".$subLabel.")";
                                                }
                                                ?>
                                                
                                                <option 
                                                    <?= in_array($lp->fvf_main_form_id, $linkedPqcs) ? "selected" : ""; ?> 
                                                    value="<?= $lp->fvf_main_form_id; ?>"
                                                    data-pqcs1="<?= $lp->pqcs1_uploaded ?>"
                                                    data-pqcs2="<?= $lp->pqcs2_uploaded ?>"
                                                    data-linked="<?= ($lp->workflow_approve_status == 13 && $lp->pqcs_linked_with) ? 1 : 0 ?>"
                                                    >
                                                    <?= $label; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-primary">Save Linkage</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- //@mitesh@16032026#PQCSLinkage -->
                <?php if($sentForAcceptance){ ?>
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab bg-white">
                        <div class="" style="padding: 0px 0px 21px 4%;"> 
                            <div class=""> 
                                <div class="form-group">
                                    <a href="<?= $sentForAcceptance->url .= (strpos($sentForAcceptance->url, '?') !== false ? '&' : '?') . 'acceptance_form_id=' . $fvf_main_form_id; ?>" class="btn btn-primary"><?=$sentForAcceptance->title?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php
            }
            else
            {
                ?>
                <div class="row verification_messsage" style="padding-top: 19px;display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>">
                    <div class="col-md-12">
                            <div class="m-portlet m-portlet--tab bg-white">
                                <div class="m-portlet__body row" style="padding: 0px 0px 21px 4%;"> 
                                    <div class="m-portlet__body row"> 
                                        <div class="form-group m-form__group">
                                            <i class="fa fa-check me-2 text-success"></i>
                                            <strong>Please review the PQCS_1 and PQCS_2 reports thoroughly before advancing to the next step.</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
            }
            ?>
        <?php
        }
        else
        {
            ?>
            <h5 style="text-align: center;font-weight: bold;color: #c91919ff;">Kindly upload PQCS by <?=$scp_user_data->scp1_email?> (SCP L1)</h5>

            <div class="m-portlet__body row" style="padding: 21px 0px 21px 35px;display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>" > 
                <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                    <div class="form-group m-form__group col-md-7">
                        <label for="PQCS2 Excel Upload">PQCS1</label><br>
                        <a href="<?=$staticReports['hero_pqcs1_sample'];?>" target="_blank" class="btn btn-success" >
                            Report
                        </a>
                        <?php
                            $file_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx";
                            if (file_exists($file_path)) {
                                $file_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx");
                                ?>
                                <a class="btn btn-primary" target="_blank" href="<?= $file_url ?>">Download</a>
                                <?php
                            }
                        ?>
                    </div> 
                    <div class="form-group m-form__group col-md-7 mt-4">
                        <label for="PQCS2 Excel Upload">PQCS2</label><br>
                        <a href="<?=$staticReports['PQCS_2_Satyam_Auto'];?>" target="_blank" class="btn btn-success" >
                            Report
                        </a>
                        <?php 
                            $file2_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx";
                            if (file_exists($file2_path)) {
                                $file2_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx");
                                echo '<a class="btn btn-primary" target="_blank" href="' . $file2_url . '">Download</a>';
                            }
                        ?>
                    </div>
                </div>
            </div>

            <?php 
            if(isset($staticReports['pqcs_combined_report']) && $department == "HMCL") { ?>
            <div class="row" style="padding-top: 0px;display:block">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab bg-white">
                        <div class="m-portlet__body row" style="padding: 0px 0px 21px 35px;display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>" > 
                            <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                <div class="form-group m-form__group col-md-7 p-0">
                                    <!-- <label for="">Combined Report</label><br> -->
                                    <a href="<?=$staticReports['pqcs_combined_report'];?>" target="_blank" class="btn btn-success" >
                                    Combined Report
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>

            <?php
        }
        ?>

    <?php
        } else if ((($_SERVER['HTTP_HOST'] == HERO_URL && !in_array($modDept, [2])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && !in_array($modDept, [70, 71])))) {
    ?>

        <!-- standard excel show -->
        <div class="row" style="padding-top: 19px;display:block">
            <div class="col-md-12">
                <div class="m-portlet m-portlet--tab bg-white">
                    <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data" >
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                        <div class="m-portlet__body row" style="padding: 34px 10px 19px;">
                            <div class="form-group m-form__group col-md-7">
                                <label for="Standard Excel Upload">Standard Excel Upload</label>
                                <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                            </div>
                            <div class="form-group m-form__group col-md-5 pt-0 pl-0 pr-0" style="margin-top:30px;">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                                <a href="<?= site_url(); ?>sample_csv/form_via_form_question_upload.xlsx" class="btn btn-secondary" download>
                                    Sample File
                                </a>  
                            </div>
                            <!-- @maulik@20092024 - add note -->
                            <div style="margin-left: 30px;"><strong>Note:- </strong>Questions with the mentioned answer type will be replaced with Textbox : Resources, Materials, SKU, QRBarCode, Linked, SpecialBarCode</div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php } else {  ?>
        <!-- standard excel show -->   
        <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            Standard Excel Upload
                        </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <!--begin::Form-->
                <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">

                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="form-group">
                                    <input class="form-control m-input" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="margin-bottom:10px;">
                                </div>
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button type="button" onclick="window.location.href='<?= site_url(); ?>sample_csv/form_via_form_question_upload.xlsx'" download="" class="btn btn-secondary downloadBtn"><img src="<?= site_url(); ?>assets/image_used/import.svg">Download sample file</button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <strong>Note:- </strong>Questions with the mentioned answer type will be replaced with Textbox : Resources, Materials, SKU, QRBarCode, Linked, SpecialBarCode
                            </div>
                        </div>
                    </div>

                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!--end::Form-->
            </div>
        </div>
    <?php } ?>
    <!--  end -->
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/j9query.min.js"></script>
<script>
    $(document).ready(function() {

        let scrollPosition = 0;

        $('#link_pqcs').on('select2:selecting', function () {

            scrollPosition = $('.select2-results__options').scrollTop();
        });

        $('#link_pqcs').on('select2:select', function () {

            setTimeout(function () {
                $('.select2-results__options').scrollTop(scrollPosition);
            }, 0);
        });

        $('#upload_form').on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $('#progress').show();
            $.ajax({
                beforeSend: function() {
                  $("#loading_ajax").show();  
                },
                complete: function() {
                  $("#loading_ajax").hide();  
                },
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = evt.loaded / evt.total * 100;
                            $('#progress').css('width', percentComplete + '%');
                            $('#progress').html(percentComplete.toFixed(0) + '%');
                        }
                    }, false);
                    return xhr;
                },
                url: '<?php echo site_url().'admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS'; ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success:function(data) {
                    //window.location.href = data;
                    //alert(data); // Show any response from the server
                    data = JSON.parse(data);
                    Swal.fire({
                        title: data.status?'Success':'Error',
                        text: data.message,
                        icon: data.status?'success':'error',
                    }).then(() => {
                        if(data.status)
                        {
                            window.location.href = data.url;
                        }
                        else
                        {
                            window.location.reload();
                        }
                    });
                },
                error: function()
                {
                    Swal.fire({
                        title: 'Error',
                        text: 'Something went wrong! Please try again',
                        icon: 'error',
                    }).then(() => {
                        window.location.reload();
                    });
                }
            });
        });

        //@mitesh@16032026#PQCSLinkage
        $('#pqcsForm').on('submit', function (e) {
            e.preventDefault(); // Stop normal form submit

            var form = this;

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to confirm? This action can't be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Confirm',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit(); // Submit form if user clicks Yes
                }
            });

        });

        //@mitesh@16032026#PQCSLinkage
        if($("#link_pqcs").length)
        {
            $("#link_pqcs").select2({
                placeholder:' Select PQCS',
                allowClear: true,
                closeOnSelect: false
            });
        }

        //@mitesh@16032026#PQCSLinkage
        var allowSubmit = false;
        $('form#pqcs_linkage_form').on('submit', function(e){
            
            if(allowSubmit){
                return true;
            }

            var showAlert = false;
            var message = new Set();

            $('#link_pqcs option:selected').each(function(){

                var pqcs1 = $(this).data('pqcs1');
                var pqcs2 = $(this).data('pqcs2');
                var linked = $(this).data('linked');

                if(pqcs1 && pqcs2){
                    message.add("PQCS 1 & PQCS 2 already uploaded form(s)");
                    showAlert = true;
                }
                else if(pqcs1){
                    message.add("Only PQCS 1 uploaded form");
                    showAlert = true;
                }
                else if(pqcs2){
                    message.add("Only PQCS 2 uploaded form");
                    showAlert = true;
                }

                if(linked){
                    message.add("Already linked PQCS form(s)");
                    showAlert = true;
                }

            });

            if(showAlert){
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    html: "<p>You have seleced following types of forms<br>"+Array.from(message).join("<br>") + "</p><br><br>Do you want to continue?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Submit',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if(result.isConfirmed){
                        allowSubmit = true;
                        $('form#pqcs_linkage_form').submit();
                    }
                });
            }

        });

    });

    let pqcs1ReportClicked = false;
    let pqcs2ReportClicked = false;
    $(".pqcs1_report").click(function(){
        pqcs1ReportClicked = true;
        showPQCSConfirmationCheckbox();
    });
    $(".pqcs2_report").click(function(){
        pqcs2ReportClicked = true;
        showPQCSConfirmationCheckbox();
    });

    function showPQCSConfirmationCheckbox()
    {
        if(pqcs1ReportClicked && pqcs2ReportClicked)
        {
            $(".pqcs_confirmation").show();
            $(".verification_messsage").hide();
        }
        else
        {
            $(".pqcs_confirmation").hide();
        }
    }
</script>
<script>
        $(document).ready(function() {
            $('#pqcs2').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $('#progressPqcs2').show();
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total * 100;
                                $('#progressPqcs2').css('width', percentComplete + '%');
                                $('#progressPqcs2').html(percentComplete.toFixed(0) + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    url: '<?php echo site_url().'admin/formviaform/main/field/process-excel'; ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success:function(data) {
                        data = JSON.parse(data);
                        if(data.status)
                        {
                            <?php
                            if($staticReports['pqcs_combined_report'])
                            {
                            ?>
                               //window.open('<?=$staticReports['pqcs_combined_report'];?>','_blank');
                            <?php
                            }
                            ?>
                        }
                        
                        Swal.fire({
                            title: data.status?'Success':'Error',
                            text: data.message,
                            icon: data.status?'success':'error',
                        }).then(() => {
                            //window.location.href = data.url;
                            window.location.reload();
                        }); 
                    }
                });
            });
        });
    </script>

<script>
        $(document).ready(function() {
            $('#ndpPqcs').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $('#progressPqcsNdp').show();
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total * 100;
                                $('#progressPqcsNdp').css('width', percentComplete + '%');
                                $('#progressPqcsNdp').html(percentComplete.toFixed(0) + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    url: '<?php echo site_url().'admin/formviaform/main/field/ndp-excel'; ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success:function(data) {
                       window.location.href = data;
                        //alert(data); // Show any response from the server
                    }
                });
            });
        });
    </script>

<script>
        $(document).ready(function() {
            $('#npdpqcs2').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $('#progressPqcs2npd').show();
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total * 100;
                                $('#progressPqcs2npd').css('width', percentComplete + '%');
                                $('#progressPqcs2npd').html(percentComplete.toFixed(0) + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    url: '<?php echo site_url().'admin/formviaform/main/field/process-excel-npd'; ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success:function(data) {
                       window.location.href = data;
                        //alert(data); // Show any response from the server
                    }
                });
            });
        });
    </script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 