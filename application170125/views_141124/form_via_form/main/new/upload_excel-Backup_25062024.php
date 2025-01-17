<?php
$this->load->view("layout/header");
$is_show = 1;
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
</style>

<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <h4 style="text-align: center;color: darkblue;"><?= $mainform_data->fvf_main_form_name; ?><div>
    </h4>
    <a href="<?= site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id; ?>" class="btn btn-secondary mb-2 ml-0">BACK</a>

    <!--  create section -->
    <div class="row" style="padding-top: 19px;">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/process-excel" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body row" style="padding: 34px 10px 19px;">
                        <div class="form-group m-form__group col-md-7">
                            <label for="Standard Excel Upload">Standard Excel Upload</label>
                            <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                        </div>
                        <div class="form-group m-form__group col-md-5 pt-0 pl-0 pr-0" style="margin-top:30px;">
                            <button type="Submit" class="btn btn-success" onclick="manangeSubmitFn()">
                                Upload
                            </button>
                            <a href="<?= site_url(); ?>sample_csv/PQCS-Excel-Format.xlsx" class="btn btn-secondary" download>
                                Sample File
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--  end -->
    <!-- @pravesh @12062024 - Upload excel   -->
    <?php
    if($_SERVER['HTTP_HOST'] == HERO_URL)
    {
    ?>

    <div class="row" style="padding-top: 19px;">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                        <div class="form-group m-form__group col-md-7">
                            <label for="PQCS Excel Upload">PQCS Excel Upload</label>
                            <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                        </div>
                        <div class="form-group col-md-5  pl-0 pr-0" style="margin-top:30px;">
                            <button type="Submit" class="btn btn-success">
                                Upload
                            </button>
                            <a href="<?= site_url(); ?>sample_csv/form_via_form_question_upload.xlsx" class="btn btn-secondary" download>
                                Sample File
                            </a> 
                        </div>
                    </div>
                </form>
                <!--@gunjan@15062024-PQCS2 excel file upload -->
                <form class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($audit_id=='0'){ echo "block";} else{ echo "none"; } ?>" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body row" style="padding: 34px 10px 19px;"> 
                        <div class="form-group m-form__group col-md-7">
                            <label for="PQCS2 Excel Upload">PQCS1</label>
                            <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                        </div>
                        <div class="form-group col-md-5  pl-0 pr-0" style="margin-top:30px;">
                            <button type="Submit" class="btn btn-success">
                                Upload
                            </button>
                            <a href="https://devn.dfos.co/app/sample_csv/PQCS.xlsx" class="btn btn-secondary" download>
                                Sample File
                            </a> 
                        </div>
                    </div>
                </form>
                <!--@end-->
            </div>
        </div>
    </div>
    <?php
        }
    ?>
</div>

<?php $this->load->view("layout/footer"); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    function manangeSubmitFn()
    {
        $("form[name=uploadform] button[type=Submit]").attr("disabled",true).text("Uploading...");
        $("form[name=uploadform]").submit();
    }
</script>