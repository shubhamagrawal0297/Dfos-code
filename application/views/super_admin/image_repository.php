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
                <form id="image-repo-form" class="m-login__form m-form" action="<?= site_url(); ?>admin/download-image-zip" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <div class="m-portlet__body">
                        <div class="row">
                            <?php
                            $companyList = $this->Sitefunction->getTableData("companies");
                            ?>
                            <div class="row col-md-12">
                                <!-- <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Select Month <span style="color:red;">*</span> </label>
                                        <select id="month" name="month" class="form-control" required="">
                                            <option value=""></option>
                                            <?php
                                            $months = [
                                                'January',
                                                'February',
                                                'March',
                                                'April',
                                                'May',
                                                'June',
                                                'July',
                                                'August',
                                                'September',
                                                'October',
                                                'November',
                                                'December'
                                            ];
                                            foreach ($months as $index => $month) {
                                                $value = str_pad($index + 1, 2, '0', STR_PAD_LEFT); // Formats as "01", "02", etc.
                                                echo "<option value=\"$value\">$month</option>";
                                            }
                                            ?>
                                            <?php
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Select Year <span style="color:red;">*</span> </label>
                                        <select id="year" name="year" class="form-control" required="">
                                            <option value=""></option>
                                            <?php
                                            for ($y = 2015; $y <= date("Y"); $y++) {
                                            ?>
                                                <option value="<?= $y; ?>"><?= $y; ?></option>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            ?>
                                        </select>
                                    </div>
                                </div> -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Start Date <span style="color:red;">*</span></label>
                                        <input type="date" name="start_date" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>End Date <span style="color:red;">*</span></label>
                                        <input type="date" name="end_date" class="form-control" required>
                                    </div>
                                </div>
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
    // $("#month").select2({
    //     placeholder: "Select Month"
    // });
    // $("#year").select2({
    //     placeholder: "Select Year"
    // });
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