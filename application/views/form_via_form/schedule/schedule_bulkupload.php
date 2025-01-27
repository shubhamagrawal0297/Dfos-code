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
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Schedule bulk-upload <?=$formData ? "(Form : {$formData->fvf_main_form_name})" : '';?>
                    </h3>
                    <div class="mt-3">
                        <?php $url_back = !$fvf_main_form_id ? "admin/formviaform/schedules-all" : "admin/formviaform/schedule/list/".$fvf_main_form_id;?>
                        <a href="<?=site_url().$url_back;?>" class="btn btn-secondary mb-2 ml-4">Back</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/schedules/bulk-upload-store" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="col-md-12 row">
                                <div class="form-group m-form__group col-md-5">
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
                                    <button type="button" name="download" class="btn btn-primary" id="btn-export-schedule" rel="<?=$fvf_main_form_id;?>" style="padding: 7px 10px;margin-top: 6px;">Download Schedule Excel</button>
                                </div>
                                <div class="col-md-5">
                                    <label>Excel File</label>
                                    <input type="file" name="excel_file" class="form-control" value="">
                                </div>
                                <div class="col-md-2" style="margin-top: 30px;">
                                    <button type="submit" name="upload" value="2" class="btn btn-success" onclick="showUploadMessage()">Excel Upload</button>
                                </div>  
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end -->
</div>

<?php $this->load->view("layout/footer");?>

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