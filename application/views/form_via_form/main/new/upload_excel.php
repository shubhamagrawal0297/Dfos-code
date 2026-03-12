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
    .action-switch {
        float: right;
        margin-top: -50px;
    }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Bulk Upload</h3>
                </div>
                <div class="action-switch">
					<!-- <a href="<?= site_url('admin/model/add'); ?>" class="btn btn-secondary">Back</a> -->
                    <a href="<?= $redirect_url ? urldecode($redirect_url) : site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id; ?>" class="btn btn-secondary mb-2 ml-0">BACK</a>
				</div>
            </div>
        </div>
		<div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <?php if($mainform_data &&  $mainform_data->fvf_main_form_name) : ?>
                <h4 style="text-align: center;color: darkblue;"><?= $mainform_data->fvf_main_form_name; ?><div>
                    </h4>
                    <!-- <a href="<?= site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id; ?>" class="btn btn-secondary mb-2 ml-0">BACK</a> -->
                    <!-- @maulik@23092024- ##backURL -->
            <?php endif; ?>
            <?php
            if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [13])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70,71]))) && ($workflowApproveStatus == 10 || $workflowApproveStatus == 3) && ($auditCount>0 || $mainFormAuditCount>0))#3 = Draft, 10 = NPD Draft,70 and 71 for QA and 13 for Hero = NPD PQCS Vendor only
            {
            ?>
                <!-- @mitesh@14042025#DeletePQCSWorkFlow -->
                <a onclick="showSweetAlert('<?=site_url('admin/formviaform/main/pqcs/delete/'.base64_encode($fvf_main_form_id))?>')" href="javascript:void(0)" class="btn btn-danger float-right delete-pqcs">
                    Delete
                </a>
            <?php
            }
            else if(((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [2])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) && ($workflowApproveStatus == 10 || $workflowApproveStatus == 3) && ($auditCount>0 || $mainFormAuditCount>0))#3 = Draft, 10 = NPD Draft,70 and 71 for QA and 13 for Hero = NPD PQCS Vendor only
            {
            ?>
                <!-- @mitesh@14042025#DeletePQCSWorkFlow -->
                <a onclick="showSweetAlert('<?=site_url('admin/formviaform/main/pqcs/delete/'.base64_encode($fvf_main_form_id))?>')" href="javascript:void(0)" class="btn btn-danger float-right delete-pqcs">
                    Delete PQCS
                </a>
            <?php
            }
            ?>
            <!--  create section -->
            <!-- <div class="row" style="padding-top: 19px;display:<?php if($_SERVER['HTTP_HOST'] == HERO_URL && ($modDept=='2')){ echo "none";} else{ echo "block"; } ?>"> -->
            
            <?php
            if($is_informationform == 0 && false)
            {
            ?>
            <div class="row" style="padding-top: 19px;display:block">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab">
                        <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data" >
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body row" style="padding: 34px 10px 19px;">
                                <div class="form-group m-form__group col-md-7">
                                    <label for="Standard Excel Upload">Standard Excel Upload 1</label>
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
            <!--  end -->
            <?php
            }
            ?>

            <?php
            if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [13])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) // 70 and 71 for QA and 13 for Hero url
            {
            ?>

            <div class="row" style="padding-top: 19px;display:block">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab">
                        <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data" >
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body row" style="padding: 34px 10px 19px;">
                                <div class="form-group m-form__group col-md-7">
                                    <label for="Standard Excel Upload">Standard Excel Upload 1</label>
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
            <!-- ndp pqcs show-->
            <div class="row" style="padding-top: 19px;display:block;">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <!--@gunjan@17102024-NDP PQCS excel file upload --> 
                            <form id="ndpPqcs" class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none";  } ?>" method="post" enctype="multipart/form-data">
                            <!-- <form class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none"; } ?>" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS" enctype="multipart/form-data"> -->
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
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
                                        
                                        <!-- <a href="https://xreport.dfos.co/reporting/site/site1/reports/2557e4d9-9635-439d-a4db-1c9c860e825f/Hero_moto_corp/hero_pqcs1_sample?showmyreports=1&audit_id_pcqs_1=<?=$auditId;  ?>" class="btn btn-success" download> -->
                                        <!-- <a href="https://dfos.azurewebsites.net/dfos/admin/bold-report/view?reporturl=https://xreport.dfos.co/reporting/site/site1/reports/02ec7754-c15a-4863-8302-1eb4be96fc02/Hero_moto_corp/NPD%20PQCS%201%20Live?audit_id_pcqs_1=<?=$auditId;  ?>" target="_blank" class="btn btn-success" > -->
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
                        <div class="m-portlet m-portlet--tab">
                        <form id="npdpqcs2" class="m-form m-form--fit m-form--label-align-right" method="post" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>">
                            <!-- <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/process-excel" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>"> -->
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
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
            } else if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [2])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) // 70 and 71 for QA and 2 for Hero url
            {
            ?>
                <?php
                if(true)
                {
                ?>
                <!-- standard excel hide -->
                <div class="row" style="padding-top: 19px;display:none">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data" >
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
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
                <?php
                }
                ?>
                <!-- pqcs 1 show-->
                <div class="row" style="padding-top: 19px;display:block">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <!--@gunjan@15062024-PQCS2 excel file upload --> 
                            <form id="upload_form" class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none";  } ?>" method="post" enctype="multipart/form-data">
                            <!-- <form class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none"; } ?>" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS" enctype="multipart/form-data"> -->
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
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
                                        <!-- <a href="https://devn.dfos.co/app/sample_csv/PQCS.xlsx" class="btn btn-secondary" download> -->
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
                                        
                                        <!-- <a href="https://xreport.dfos.co/reporting/site/site1/reports/2557e4d9-9635-439d-a4db-1c9c860e825f/Hero_moto_corp/hero_pqcs1_sample?showmyreports=1&audit_id_pcqs_1=<?=$auditId;  ?>" class="btn btn-success" download> -->
                                        <!-- <a href="https://dfos.azurewebsites.net/dfos/admin/bold-report/view?reporturl=https://xreport.dfos.co/reporting/site/site1/reports/2557e4d9-9635-439d-a4db-1c9c860e825f/Hero_moto_corp/hero_pqcs1_sample?audit_id_pcqs_1=<?=$auditId;  ?>" target="_blank" class="btn btn-success" > -->
                                        <a href="<?=$staticReports['hero_pqcs1_sample'];?>" target="_blank" class="btn btn-success" >
                                            Report
                                        </a>
                                        <!-- @uditprajapati@22072025 - upload excel file -->
                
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
                                </div>
                            </div>
                        

                            <!--@end-->
                        </div>
                    </div>
                </div>

                <!-- pqcs 2 show-->
                <div class="row" style="padding-top: 19px;display:block">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                        <form id="pqcs2" class="m-form m-form--fit m-form--label-align-right" method="post" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>">
                            <!-- <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/process-excel" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>"> -->
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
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
                                        <!-- <a href="https://xreport.dfos.co/reporting/site/site1/reports/72c90106-ccaa-4ef4-bb09-8f0646f8845e/Hero_moto_corp/PQCS_2_Satyam_Auto?showmyreports=1&detail=<?=$fvf_main_form_id;  ?>" class="btn btn-success" download> -->
                                        <!-- <a href="https://dfos.azurewebsites.net/dfos/admin/bold-report/view?reporturl=https://xreport.dfos.co/reporting/site/site1/reports/72c90106-ccaa-4ef4-bb09-8f0646f8845e/Hero_moto_corp/PQCS_2_Satyam_Auto?detail=<?=$fvf_main_form_id;  ?>" target="_blank" class="btn btn-success" > -->
                                        <a href="<?=$staticReports['PQCS_2_Satyam_Auto'];?>" target="_blank" class="btn btn-success" >
                                            Report
                                        </a>
                                        <!-- @uditprajapati@22072025 - upload excel file -->
                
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

                <!-- ndp pqcs show-->
                <div class="row" style="padding-top: 19px;display:none;">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <!--@gunjan@17102024-NDP PQCS excel file upload --> 
                            <form id="ndpPqcs" class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none";  } ?>" method="post" enctype="multipart/form-data">
                            <!-- <form class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none"; } ?>" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS" enctype="multipart/form-data"> -->
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                                <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                    <div class="form-group m-form__group col-md-7">
                                        <label for="NDP PQCS Excel Upload">NPD PQCS</label>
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
                                        <label for="NDP PQCS Excel Upload">NDP PQCS</label><br>
                                        
                                        <!-- <a href="https://xreport.dfos.co/reporting/site/site1/reports/2557e4d9-9635-439d-a4db-1c9c860e825f/Hero_moto_corp/hero_pqcs1_sample?showmyreports=1&audit_id_pcqs_1=<?=$auditId;  ?>" class="btn btn-success" download> -->
                                        <a href="<?=$staticReports['hero_pqcs1_sample'];?>" target="_blank" class="btn btn-success" download>
                                            Report
                                        </a> 
                                    </div>
                                </div>
                            </div>
                        

                            <!--@end-->
                        </div>
                    </div>
                </div>

            <?php
                } else if ((($_SERVER['HTTP_HOST'] == HERO_URL && !in_array($modDept, [2])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && !in_array($modDept, [70, 71])))) {
            ?>
                <?php
                if(true)
                {
                ?>
                <!-- standard excel show -->
                <div class="row" style="padding-top: 19px;display:block">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data" >
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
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

                <?php
                }
                ?>

                <!-- pqcs 1 hide-->
                <div class="row" style="padding-top: 19px;display:none">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <!--@gunjan@15062024-PQCS2 excel file upload --> 
                            <form id="upload_form" class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none";  } ?>" method="post" enctype="multipart/form-data">
                            <!-- <form class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none"; } ?>" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS" enctype="multipart/form-data"> -->
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                                <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                    <div class="form-group m-form__group col-md-7">
                                        <label for="PQCS2 Excel Upload">PQCS1</label>
                                        <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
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
                                    <div id="progress" style="width: 0%; background-color: #00a963; color: white; padding: 5px;display:none;margin:0px 29px 0px;"></div>
                                </div>
                            </form>
                            
                            <div class="m-portlet__body row" style="padding: 21px 0px 21px 35px; display:<?php if($auditCount>0){ echo "block";} else{ echo "none"; } ?>"> 
                            <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                                    <div class="form-group m-form__group col-md-7">
                                        <label for="PQCS2 Excel Upload">PQCS1</label><br>
                                        
                                        <!-- <a href="https://xreport.dfos.co/reporting/site/site1/reports/2557e4d9-9635-439d-a4db-1c9c860e825f/Hero_moto_corp/hero_pqcs1_sample?showmyreports=1&audit_id_pcqs_1=<?=$auditId;  ?>" class="btn btn-success" download> -->
                                        <!-- <a href="https://dfos.azurewebsites.net/dfos/admin/bold-report/view?reporturl=https://xreport.dfos.co/reporting/site/site1/reports/2557e4d9-9635-439d-a4db-1c9c860e825f/Hero_moto_corp/hero_pqcs1_sample?audit_id_pcqs_1=<?=$auditId;  ?>" target="_blank" class="btn btn-success" > -->
                                        <a href="<?=$staticReports['hero_pqcs1_sample'];?>" target="_blank" class="btn btn-success" >
                                            Report
                                        </a> 
                                    </div>
                                </div>
                            </div>
                        

                            <!--@end-->
                        </div>
                    </div>
                </div>

                <!-- pqcs 2 hide-->
                <div class="row" style="padding-top: 19px;display:none">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                        <form id="pqcs2" class="m-form m-form--fit m-form--label-align-right" method="post" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>">
                            <!-- <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/process-excel" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>"> -->
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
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
                                        <!-- <a href="https://xreport.dfos.co/reporting/site/site1/reports/72c90106-ccaa-4ef4-bb09-8f0646f8845e/Hero_moto_corp/PQCS_2_Satyam_Auto?showmyreports=1&detail=<?=$fvf_main_form_id;  ?>" class="btn btn-success" download> -->
                                        <!-- <a href="https://dfos.azurewebsites.net/dfos/admin/bold-report/view?reporturl=https://xreport.dfos.co/reporting/site/site1/reports/72c90106-ccaa-4ef4-bb09-8f0646f8845e/Hero_moto_corp/PQCS_2_Satyam_Auto?detail=<?=$fvf_main_form_id;  ?>" target="_blank" class="btn btn-success" > -->
                                        <a href="<?=$staticReports['PQCS_2_Satyam_Auto'];?>" target="_blank" class="btn btn-success" >
                                            Report
                                        </a> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else {  ?>
                <!-- standard excel show -->
                <?php
                if(true)
                {
                ?>
                <div class="row" style="display:block">
                    <div class="col-md-12">
                        
                        <div class="m-portlet m-portlet--tab">
                            <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data" >
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">

                                <div class="m-portlet__body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Standard Excel Upload</label>
                                                <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="ml-3 mb-3">
                                            <button type="button" onclick="window.location.href='<?=site_url();?>sample_csv/form_via_form_question_upload.xlsx'" download="" class="btn btn-secondary downloadBtn"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div style="margin-left: 30px;"><strong>Note:- </strong>Questions with the mentioned answer type will be replaced with Textbox : Resources, Materials, SKU, QRBarCode, Linked, SpecialBarCode</div>
                                    </div>
                                </div>
                                <div class="m-portlet__foot m-portlet__foot--fit">
                                    <div class="m-form__actions">
                                        <div class="row">
                                            <div class="col-12">
                                                <button type="Submit" class="btn btn-success"> Upload </button>
                                                <button type="button" onclick="location.reload();" class="btn btn-secondary">Cancel</button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php
                }
                ?>
            <?php } ?>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/j9query.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#upload_form').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $('#progress').show();
                $.ajax({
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
                       window.location.href = data;
                        //alert(data); // Show any response from the server
                    }
                });
            });
        });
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
                       window.location.href = data;
                        //alert(data); // Show any response from the server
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
 