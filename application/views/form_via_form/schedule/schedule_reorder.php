<!-- //@mitesh@29102025#ScheduleReorder -->
<?php 
    $this->load->view("layout/header");
?>
<style type="text/css">
    .hide{
        display: none;
    }
    #schedule-upload-message {
        margin: auto;
        color: white;
        text-align: center;
        font-size: 2rem;
        margin: auto 15%;
    }
</style>
<div class="m-content">
    <!-- with php excel -->
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;">
                    <h3 class="m-portlet__head-text">
                        <span  style="float: left;margin-top:8px;word-break: break-word;" >Schedule Re-Order <?=$formData ? "(Form : {$formData->fvf_main_form_name})" : '';?></span>
                        <?php $url_back = !$fvf_main_form_id ? "admin/formviaform/schedules-all" : "admin/formviaform/schedule/list/".$fvf_main_form_id;?>
                        <a href="<?=site_url().$url_back;?>" style="float: right;background-color: #F8FAFC;color: #6C7D91;" class="btn btn-white hidden">Back</a>
                    </h3>
                </div>
                
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?php $this->load->view("layout/flash_messages"); ?>
                <div class="m-portlet__body">
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/schedules/re-order-store" enctype="multipart/form-data">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                        <div class="m-portlet__body">
                            <div class="row">
                                <div class="ml-3 mb-3">
                                    <b>Note:</b> Download the Excel file, update the values in the “Schedule Order No” column (the last column in the list), and then upload the same file here to update the schedule order.
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Upload File</label>
                                        <input type="file" name="excel_file" class="form-control" required="" value="" accept=".xlsx" />
                                        <!-- <a href="<?= site_url(); ?>sample_csv/user_add_csv_techfiles.csv" download>Download sample file</a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <!-- <button type="Submit" class="btn btn-success"> Submit </button> -->
                                        <button type="submit" name="upload" value="2" class="btn btn-success" onclick="showUploadMessage()">Excel Upload</button>
                                        <button type="button" onclick="location.reload();" class="btn btn-secondary">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- end -->
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>

<script type="text/javascript">
    function showUploadMessage(){
        $("#loading_ajax").show();
        $("#loading_ajax").css('display','flex');
        $("#loading_ajax").css('display','flex');
        $("#loading_ajax").html('<div id="schedule-upload-message">We are uploading schedules to the database. Please refrain from performing any activities or closing your browser until the schedules have been successfully uploaded.</div>').show();
    }
</script>