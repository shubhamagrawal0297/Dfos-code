<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Image Repository
                            </h3>
                        </div>
                    </div>
                    <div class="back-btn">
                        <a href="<?= site_url() ?>admin/company/list" class="btn btn-secondary">Back</a>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form id="image-repo-form" class="m-login__form m-form" action="<?= site_url(); ?>admin/download-image-zip" method="post" novalidate>
                    <div class="m-portlet__body">
                        <div class="row">
                            <?php
                            $companyList = $this->Sitefunction->getTableData("companies");
                            ?>
                            <div class="row col-md-12">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Select Company <span style="color:red;">*</span> </label>
                                        <select id="company_id" name="company_id" class="form-control" required="">
                                            <option value=""></option>
                                            <?php
                                            foreach ($companyList as $key => $value) {
                                            ?>
                                                <option value="<?= $value->company_id; ?>"><?= $value->company_id; ?> - <?= $value->company_name; ?></option>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot">
                        <div class="row ">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Download Zip
                                </button>
                                <a href="<?= site_url(); ?>admin/company/list" class="btn btn-secondary"> Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<script type="text/javascript">
    $("#company_id").select2({
        placeholder: "Select Company"
    });
    /*
    $("#image-repo-form").submit(function(){
        $("#loading_ajax").show();
         // Allow form submission to continue
         setTimeout(function () {
            $('#loading_ajax').hide(); // Optionally hide loader after some time if necessary
        }, 5000); // Adjust timeout based on download time
    });
    */
</script>