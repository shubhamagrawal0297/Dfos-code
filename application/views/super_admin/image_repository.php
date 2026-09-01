<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    .image-repo-card {
        font-family: 'Outfit', sans-serif !important;
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important;
        padding: 32px !important;
        margin-bottom: 30px !important;
    }

    .image-repo-card .m-portlet__body {
        padding: 0 !important;
    }

    .image-repo-card label {
        font-family: 'Outfit', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        margin-bottom: 8px !important;
    }

    .image-repo-card label span {
        color: #EF4444 !important;
    }

    .image-repo-card .form-control {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        padding: 8px 14px !important;
        font-size: 14px !important;
        color: #334155 !important;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
        font-family: 'Outfit', sans-serif !important;
    }

    .image-repo-card .select2-container--default .select2-selection--single {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 !important;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
        font-family: 'Outfit', sans-serif !important;
    }

    .image-repo-card .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        padding-left: 14px !important;
        padding-right: 30px !important;
        color: #334155 !important;
        font-size: 14px !important;
        width: 100% !important;
        text-align: left !important;
    }

    .image-repo-card .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94A3B8 !important;
    }

    .image-repo-card .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .image-repo-card .select2-container--default .select2-selection--single .select2-selection__arrow b {
        position: static !important;
        margin: 0 !important;
    }

    .image-repo-card .select2-container {
        width: 100% !important;
    }

    .image-repo-card .form-control:focus,
    .image-repo-card .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #3B82F6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
        outline: none !important;
    }

    /* Form buttons */
    .image-repo-card .btn-success {
        background-color: #5670F1 !important;
        border: none !important;
        border-radius: 8px !important;
        color: #FFFFFF !important;
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        transition: all 0.15s ease !important;
        cursor: pointer !important;
    }

    .image-repo-card .btn-success:hover {
        background-color: #445cc7 !important;
    }

    .image-repo-card .btn-secondary {
        background-color: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 8px !important;
        color: #6C7D91 !important;
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        transition: all 0.15s ease !important;
        text-decoration: none !important;
        display: inline-block !important;
    }

    .image-repo-card .btn-secondary:hover {
        background-color: #F8FAFC !important;
        color: #475569 !important;
        border-color: #CBD5E1 !important;
    }

    /* Page Header Section */
    .company-header-container {
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        padding: 20px 24px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        font-family: 'Outfit', sans-serif !important;
    }

    .image-repo-back-btn {
        background-color: #FFFFFF !important;
        border: 1px solid #3B82F6 !important;
        color: #3B82F6 !important;
        padding: 8px 20px !important;
        border-radius: 8px !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
        font-family: 'Outfit', sans-serif !important;
    }

    .image-repo-back-btn:hover {
        background-color: #F0F6FF !important;
        border-color: #2563EB !important;
        color: #2563EB !important;
        text-decoration: none !important;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Section -->
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container" style="margin-bottom: 24px !important;">
                <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; flex-direction: column;">
                        <h1 class="main-page-title" style="margin: 0 0 2px 0 !important; font-size: 20px !important; font-weight: 600 !important; font-family: 'Outfit', sans-serif !important; color: #0F172A !important;">Image Repository</h1>
                        <p class="main-page-desc" style="margin: 0 !important; font-size: 13px !important; color: #64748B !important; font-family: 'Outfit', sans-serif !important;">Select date range and company to download ZIP file of images.</p>
                    </div>
                    <div>
                        <a href="<?= site_url() ?>admin/company/list" class="image-repo-back-btn">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-top: -1px;"><polyline points="15 18 9 12 15 6"></polyline></svg> Back
                        </a>
                    </div>
                </div>
            </div>

            <div class="m-portlet m-portlet--tab image-repo-card">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form id="image-repo-form" class="m-login__form m-form" action="<?= site_url(); ?>admin/download-image-zip" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <div class="m-portlet__body">
                        <div class="row">
                            <?php
                            $companyList = $this->Sitefunction->getTableData("companies");
                            ?>
                            <div class="row col-md-12">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Start Date <span>*</span></label>
                                        <input type="date" name="start_date" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>End Date <span>*</span></label>
                                        <input type="date" name="end_date" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Select Company <span>*</span> </label>
                                        <select id="company_id" name="company_id" class="form-control" required="">
                                            <option value=""></option>
                                            <?php
                                            foreach ($companyList as $key => $value) {
                                            ?>
                                                <option value="<?= $value->company_id; ?>"><?= $value->company_id; ?> - <?= $value->company_name; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot pl-0 pr-0 pb-0" style="border-top: 1px solid #E2E8F0 !important; padding: 20px 0 0 0 !important; margin-top: 24px !important; background: transparent !important;">
                        <div class="row">
                            <div class="col-12 text-right">
                                <a href="<?= site_url(); ?>admin/company/list" class="btn btn-secondary"> Cancel</a>
                                <button type="Submit" class="btn btn-success">
                                    Download Zip
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script type="text/javascript">
    $("#company_id").select2({
        placeholder: "Select Company",
        width: '100%'
    });
</script>