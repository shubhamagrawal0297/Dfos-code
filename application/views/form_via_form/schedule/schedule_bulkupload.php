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
                        <span  style="float: left;margin-top:8px;word-break: break-word;" >Schedule bulk-upload <?=$formData ? "(Form : {$formData->fvf_main_form_name})" : '';?></span>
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
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/schedules/bulk-upload-store" enctype="multipart/form-data">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                        <div class="m-portlet__body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Year</label>
                                        <select class="form-control" name="year" id="yearId">
                                            <?php 
                                                $currentYear = date('Y');
                                                $startYear = $currentYear - 1;
                                                $endYear = $currentYear + 1;
                                                for ($year = $startYear; $year <= $endYear; $year++) {
                                                    echo "<option value='{$year}'>{$year}</option>";
                                                }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Upload File</label>
                                        <input type="file" name="excel_file" class="form-control" required="" value="" accept=".csv,.xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" />
                                        <!-- <a href="<?= site_url(); ?>sample_csv/user_add_csv_techfiles.csv" download>Download sample file</a> -->
                                    </div>
                                </div>
                               
                            </div>
                            <div class="row">
                                <div class="ml-3 mb-3">
                                    <button type="button" download="" class="btn btn-secondary downloadBtn" id="btn-export-schedule" rel="<?=$fvf_main_form_id;?>" ><img src="<?=site_url();?>assets/image_used/import.svg">Download Schedule Excel</button>
                                </div>
                                <div class="col-md-12"><small><strong>Note:</strong> Schedule start date and end date should be in <strong>d-m-Y</strong> format (Example: 31-12-2025)</small></div>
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
    $("#btn-export-schedule").on('click',function(){
        var fvf_main_form_id = $(this).attr("rel");
        var year = $("#yearId").val();
        $.ajax({
            type: 'post',
            url: site_url+'admin/formviaform/schedules/bulk-upload-store',
            data:{fvf_main_form_id:fvf_main_form_id,year:year,download:1},
            success:function(data){
                var respons = JSON.parse(data);
                var filename = respons.name;
                var fileurl = respons.file;
                var downloadLink = document.createElement("a");
                downloadLink.href = fileurl;
                downloadLink.download = filename;
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }
        });
    });
    function showUploadMessage(){
        $("#loading_ajax").show();
        $("#loading_ajax").css('display','flex');
        $("#loading_ajax").css('display','flex');
        $("#loading_ajax").html('<div id="schedule-upload-message">We are uploading schedules to the database. Please refrain from performing any activities or closing your browser until the schedules have been successfully uploaded.</div>').show();
    }
</script>