<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_plant_asset = $this->session->userdata("is_user_logged_in")['is_plant_asset'];

?>
<?php $this->load->view("layout/header");?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    /* Premium fonts and container style */
    div.m-content {
        min-height: 200px !important;
        font-family: 'Outfit', sans-serif !important;
    }
    
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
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

    /* Card custom styling */
    .upload-image-card,
    .image-table-portlet,
    #sample_1 {
        font-family: 'Outfit', sans-serif !important;
    }

    .upload-image-card {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important;
        padding: 32px !important;
        margin-bottom: 30px !important;
    }

    .upload-image-card .m-portlet__body {
        padding: 0 !important;
    }

    .upload-image-card .m-portlet__head {
        border-bottom: none !important;
        height: auto !important;
        padding: 0 0 20px 0 !important;
    }

    .upload-image-card .m-portlet__head-title h3 {
        font-family: 'Outfit', sans-serif !important;
        font-weight: 600 !important;
        font-size: 18px !important;
        color: #0F172A !important;
        margin: 0 !important;
    }

    .upload-image-card label {
        font-family: 'Outfit', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        margin-bottom: 8px !important;
    }

    .upload-image-card label span {
        color: #EF4444 !important;
    }

    .upload-image-card .form-control {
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

    /* @shiv.shankar - Added custom select2 styles and update it for responsive design*/
    .upload-image-card .select2-container--default .select2-selection--single,
    .image-table-portlet .select2-container--default .select2-selection--single {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        display: block !important; 
        position: relative !important; 
        box-shadow: none !important;
        font-family: 'Outfit', sans-serif !important;
    }

    /* @shiv.shankar - Added custom select2 styles and update it for responsive design*/
    .upload-image-card .select2-container--default .select2-selection--single .select2-selection__rendered,
    .image-table-portlet .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        padding: 0 30px 0 14px !important;
        margin: 0 !important;
        color: #334155 !important;
        font-size: 14px !important;
        display: block !important;
        text-align: left !important;
        vertical-align: middle !important;
    }

    /* @shiv.shankar - Added custom select2 styles and update it for responsive design*/
    .upload-image-card .select2-container--default .select2-selection--single .select2-selection__placeholder,
    .image-table-portlet .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94A3B8 !important;
    }

    /* FIX: Force flex centering and remove theme transforms that push the arrow out */
    .upload-image-card .select2-container--default .select2-selection--single .select2-selection__arrow,
    .image-table-portlet .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        position: absolute !important;
        top: 0 !important;
        right: 0 !important;
        width: 30px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        transform: none !important; 
    }

    /* FIX: Reset the internal icon/caret */
    .upload-image-card .select2-container--default .select2-selection--single .select2-selection__arrow b,
    .image-table-portlet .select2-container--default .select2-selection--single .select2-selection__arrow b,
    .upload-image-card .select2-container--default .select2-selection--single .select2-selection__arrow i,
    .image-table-portlet .select2-container--default .select2-selection--single .select2-selection__arrow i {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        margin: 0 !important;
        transform: none !important;
    }

    /* @shiv.shankar - Added custom select2 styles*/
    .upload-image-card .select2-container,
    .image-table-portlet .select2-container {
        width: 100% !important;
        display: block !important;
    }

    /* @shiv.shankar - Added custom responsive styles for company filter*/
    .company-filter-responsive {
        display: inline-block; 
        width: 100%; 
        max-width: 300px; 
        margin-right: 12px; 
        vertical-align: middle;
    }

    /* @shiv.shankar - Added custom responsive styles for company filter*/
    .company-filter-responsive .form-group {
        width: 100%;
        margin-bottom: 0 !important;
    }

    .upload-image-card .form-control:focus,
    .upload-image-card .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #3B82F6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
        outline: none !important;
    }

    /* Form buttons */
    .upload-image-card .btn-success {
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

    .upload-image-card .btn-success:hover {
        background-color: #445cc7 !important;
    }

    /* List Card overrides */
    .image-table-portlet {
        background-color: #FFFFFF !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        padding: 24px !important;
        margin-top: 15px !important;
    }

    .image-table-portlet .m-portlet__head {
        border-bottom: none !important;
        height: auto !important;
        padding: 0 0 20px 0 !important;
    }

    .image-table-portlet .m-portlet__head-title h3 {
        font-family: 'Outfit', sans-serif !important;
        font-weight: 600 !important;
        font-size: 18px !important;
        color: #0F172A !important;
        margin: 0 !important;
    }

    .image-table-portlet .m-portlet__body {
        padding: 0 !important;
    }

    /* Table custom overrides matching reference */
    #sample_1_wrapper #sample_1 {
        border-collapse: collapse !important;
        border: none !important;
    }
    #sample_1_wrapper thead th,
    #sample_1_wrapper .dataTables_scrollHead thead th,
    #sample_1_wrapper .dataTables_scrollHead table thead th,
    .dataTables_scrollHead table thead th,
    #sample_1 thead th {
        background-color: #F8FAFC !important;
        color: #2C2D33 !important;
        font-size: 14px !important;
        font-weight: 400 !important;
        letter-spacing: normal !important;
        text-transform: uppercase !important;
        border-bottom: 1px solid #E1E2E9 !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        padding: 10px 12px !important;
        vertical-align: middle !important;
    }
    #sample_1_wrapper tbody td {
        padding: 10px 12px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #E1E2E9 !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        font-size: 14px !important;
        color: #6E7079 !important;
        font-family: Poppins !important;
        font-weight: 400;
        background-color: #FFFFFF !important;
    }
    #sample_1_wrapper tbody tr {
        transition: background-color 0.2s ease !important;
    }
    #sample_1_wrapper tbody tr:hover {
        background-color: #F8FAFC !important;
    }
    #sample_1_wrapper tbody tr:hover td {
        background-color: #F8FAFC !important;
    }
    #sample_1_wrapper tbody td:first-child {
        font-weight: 500 !important;
        color: #1f2937 !important;
    }

    /* Search capsule styles */
    #sample_1_filter {
        float: left !important;
        margin-bottom: 15px !important;
    }
    #sample_1_filter label {
        position: relative !important;
        display: inline-flex !important;
        align-items: center !important;
        margin-bottom: 0 !important;
    }
    #sample_1_filter img {
        position: absolute !important;
        left: 14px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        margin-top: 0 !important;
        margin-left: 0 !important;
        width: 14px !important;
        height: 14px !important;
        pointer-events: none !important;
    }
    #sample_1_filter input {
        border: 1px solid #DBE3EE !important;
        border-radius: 10px !important;
        padding: 8px 16px 8px 38px !important;
        font-size: 14px !important;
        color: #1F2937 !important;
        background-color: #FFFFFF !important;
        height: 40px !important;
        outline: none !important;
        width: 260px !important;
        transition: all 0.2s ease !important;
    }
    table.dataTable.display tbody td{
        border-top: 1px solid #ddd !important;
        border-bottom: 1px solid #ddd !important;
    }
    #sample_1_filter input:focus {
        border-color: #93C5FD !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
    }

    /* Datatable Excel & PDF green outline buttons */
    #sample_1_wrapper .dt-buttons {
        float: right !important;
        margin-bottom: 15px !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    #sample_1_wrapper button.dt-button.buttons-excel {
        background-color: #EAF8F0 !important;
        border: 1px solid #519C66 !important;
        color: #519C66 !important;
        border-radius: 10px !important;
        padding: 8px 20px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        height: 40px !important;
        width: auto !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
        margin-left: 10px !important;
        text-transform: none !important;
    }
    #sample_1_wrapper button.dt-button.buttons-excel:hover {
        background-color: #D1EEDC !important;
        border-color: #388E3C !important;
        color: #2E7D32 !important;
    }
    #sample_1_wrapper button.dt-button.buttons-excel img {
        width: 16px;
        height: 16px;
        filter: none !important;
    }

    /* DataTable footer — length, info, pagination */
    .sf-dt-footer {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 12px 20px !important;
        width: 100% !important;
        margin: 20px 0 0 0 !important;
        padding: 14px 18px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }

    .sf-dt-footer__meta {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 10px 18px !important;
        min-width: 0 !important;
    }

    .sf-dt-footer .dataTables_length,
    .sf-dt-footer .dataTables_info {
        display: block !important;
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
        text-align: left !important;
    }

    .sf-dt-footer .dataTables_length label {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        margin: 0 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #64748b !important;
        white-space: nowrap !important;
    }

    .sf-dt-footer .dataTables_length select {
        width: auto !important;
        min-width: 68px !important;
        height: 36px !important;
        margin: 0 !important;
        padding: 0 30px 0 12px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        background-color: #fff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 10px center !important;
        background-size: 12px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #334155 !important;
        cursor: pointer !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
    }

    .sf-dt-footer .dataTables_length select:hover {
        border-color: #cbd5e1 !important;
    }

    .sf-dt-footer .dataTables_length select:focus {
        outline: none !important;
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
    }

    .sf-dt-footer .dataTables_info {
        position: relative !important;
        padding-left: 18px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #64748b !important;
        line-height: 1.4 !important;
    }

    .sf-dt-footer .dataTables_info::before {
        content: "" !important;
        position: absolute !important;
        left: 0 !important;
        top: 50% !important;
        width: 1px !important;
        height: 22px !important;
        background: #dbe3ee !important;
        transform: translateY(-50%) !important;
    }

    .sf-dt-footer .dataTables_paginate {
        display: inline-flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        margin-left: auto !important;
        float: none !important;
        padding: 0 !important;
    }

    .sf-dt-footer .dataTables_paginate .paginate_button {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 36px !important;
        height: 36px !important;
        margin: 0 3px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        background: #fff !important;
        background-image: none !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        color: #475569 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        cursor: pointer !important;
        transition: all 0.15s ease !important;
        padding: 0 12px !important;
    }

    .sf-dt-footer .dataTables_paginate li.paginate_button {
        padding: 0 !important;
    }

    .sf-dt-footer .dataTables_paginate li.paginate_button a {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 36px !important;
        height: 36px !important;
        padding: 0 12px !important;
        color: inherit !important;
        text-decoration: none !important;
    }

    .sf-dt-footer .dataTables_paginate .paginate_button.previous,
    .sf-dt-footer .dataTables_paginate .paginate_button.next {
        min-width: 36px !important;
        padding: 0 !important;
        font-size: 16px !important;
        font-weight: 500 !important;
    }

    .sf-dt-footer .dataTables_paginate li.paginate_button.previous a,
    .sf-dt-footer .dataTables_paginate li.paginate_button.next a {
        padding: 0 !important;
    }

    .sf-dt-footer .dataTables_paginate .paginate_button.current,
    .sf-dt-footer .dataTables_paginate .paginate_button.current:hover,
    .sf-dt-footer .dataTables_paginate .paginate_button.active,
    .sf-dt-footer .dataTables_paginate .paginate_button.active:hover {
        background: #1f73bc !important;
        border-color: #1f73bc !important;
        box-shadow: 0 4px 10px rgba(31, 115, 188, 0.22) !important;
    }

    .sf-dt-footer .dataTables_paginate .paginate_button.current a,
    .sf-dt-footer .dataTables_paginate .paginate_button.active a {
        color: #fff !important;
    }

    .sf-dt-footer .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current):not(.active) {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
    }

    .sf-dt-footer .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current):not(.active) a {
        color: #1e293b !important;
    }

    .sf-dt-footer .dataTables_paginate .paginate_button.disabled,
    .sf-dt-footer .dataTables_paginate .paginate_button.disabled:hover,
    .sf-dt-footer .dataTables_paginate .paginate_button.disabled:active {
        opacity: 0.42 !important;
        cursor: not-allowed !important;
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        box-shadow: none !important;
    }

    .sf-dt-footer .dataTables_paginate .paginate_button.disabled a {
        color: #94a3b8 !important;
        cursor: not-allowed !important;
    }

    .sf-dt-footer .dataTables_paginate .ellipsis {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 28px !important;
        height: 36px !important;
        padding: 0 4px !important;
        color: #94a3b8 !important;
        font-weight: 600 !important;
    }

    /* Mobile Responsiveness for DataTable Headers and Buttons */
    /* @shiv.shankar - Added custom responsive styles for DataTable Headers and Buttons*/
    @media (max-width: 767px) {
        #sample_1_wrapper .dt-buttons {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            float: none !important;
            align-items: stretch !important;
            margin-top: 10px !important;
            margin-bottom: 0 !important;
        }
        
        .company-filter-responsive {
            width: 100% !important;
            max-width: 100% !important;
            margin-right: 0 !important;
            margin-bottom: 12px !important;
            display: block !important;
        }
        
        #sample_1_wrapper button.dt-button.buttons-excel {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-bottom: 16px !important;
            justify-content: center !important;
            display: flex !important;
        }
        
        #sample_1_filter {
            float: none !important;
            text-align: left !important;
            margin-bottom: 12px !important;
            width: 100% !important;
            display: block !important;
        }
        
        #sample_1_filter label {
            width: 100% !important;
            display: block !important;
        }
        
        #sample_1_filter input {
            width: 100% !important;
            max-width: 100% !important;
            display: block !important;
            box-sizing: border-box !important;
        }
    }

    /* Prevent clipping issues */
    .dataTables_scrollBody {
        overflow: visible !important;
        border-bottom: none !important;
        border-top: none !important;
    }
    .dataTables_scroll {
        overflow: visible !important;
    }
    .dataTables_scrollBody table {
        border-top: none !important;
        border-bottom: none !important;
    }
    .dataTables_scrollBody::-webkit-scrollbar {
        height: 6px;
    }
    .dataTables_scrollBody::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 3px;
    }
    .dataTables_scrollBody::-webkit-scrollbar-track {
        background: #F1F5F9;
    }

    div.dt-buttons {
        right: 0 !important;
    }
    button.dt-button {
        margin-right: 0 !important;
    }
    .dataTables_wrapper {
        margin-top: 0 !important;
    }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Section -->
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container" style="margin-bottom: 24px !important;">
                <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; flex-direction: column;">
                        <h1 class="main-page-title" style="margin: 0 0 2px 0 !important; font-size: 20px !important; font-weight: 600 !important; font-family: 'Outfit', sans-serif !important; color: #0F172A !important;">Module Images</h1>
                        <p class="main-page-desc" style="margin: 0 !important; font-size: 13px !important; color: #64748B !important; font-family: 'Outfit', sans-serif !important;">Upload and manage application module images by company.</p>
                    </div>
                </div>
            </div>

            <!-- Upload Card -->
            <div class="m-portlet m-portlet--tab upload-image-card">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Upload Module Image
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/module-images/store" method="post" enctype="multipart/form-data" id="ModuleImageForm">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <div class="m-portlet__body" style="overflow-x: hidden;">
                        <div class="row">
                            <?php
                            $companyList = $this->Sitefunction->getTableData("companies");
                            ?>
                            <div class="col-md-6 col-12 mb-4 mb-md-0">
                                <div class="form-group mb-0">
                                    <label for="imgInp" class="form-label">
                                        Select Image <span>*</span>
                                    </label>
                                    <input type="file" name="module_images[]" accept="image/png, image/gif, image/jpeg, image/jpg" multiple class="form-control" id="imgInp" required style="padding-top: 6px;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12 mb-4 mb-md-0">
                                <div class="form-group mb-0">
                                    <label>Select Company <span>*</span></label>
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
                        <div class="row">
                            <div class="col-12">
                                <div style="border-top: 1px solid #E2E8F0 !important; padding-top: 24px; margin-top: 24px; text-align: right;">
                                    <button type="Submit" class="btn btn-success">
                                        Upload
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- List Card -->
    <div class="row" id="module-images-container" style="display: none;">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab image-table-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Module Images
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="m-portlet__body">
                    <!-- Hidden container that will be moved into .dt-buttons via jQuery -->
                    <div id="company_filter_wrapper" class="company-filter-responsive">
                        <div class="form-group mb-0">
                            <input type="hidden" name="company_id" value="<?= $company_id ?>">
                            <select id="company" name="company" class="form-control" required="" onchange="filterImages()">
                                <option value=""></option>
                                <?php
                                foreach ($companyList as $key => $value) {
                                ?>
                                    <option <?= $company_id == $value->company_id ? "selected" : ""; ?> value="<?= $value->company_id; ?>"><?= $value->company_id; ?> - <?= $value->company_name; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Images</th>
                                <th>File Name</th>
                                <th>Company</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $base_upload_path = IMAGES_UPLOAD_DISPLAY_PATH; // Base directory where company folders are stored

                            // Check if the base directory exists
                            if (is_dir($base_upload_path)) {
                                // Get directories in the base path
                                if (!empty($company_id)) {
                                    $company_dirs = array($base_upload_path . $company_id);
                                } else {
                                    $company_dirs = glob($base_upload_path . "/*", GLOB_ONLYDIR);
                                }

                                if (!empty($company_dirs)) {
                                    $id = 1; // Initialize ID for the rows

                                    // Loop through each directory
                                    foreach ($company_dirs as $company_dir) {
                                        $module_logos_path = $company_dir . "/module_logos/";

                                        // Only process directories that contain the "module_logos" subdirectory
                                        if (is_dir($module_logos_path)) {
                                            // Get all image files from the module_logos directory
                                            $image_files = glob($module_logos_path . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);

                                            if (!empty($image_files)) {
                                                // Sort images by last modified time (newest first)
                                                usort($image_files, function ($a, $b) {
                                                    return filemtime($b) - filemtime($a); // newest first
                                                });

                                                // Display images
                                                foreach ($image_files as $image) {
                                                    $filename = basename($image); // Get the file name
                                                    $file_url = base_url() . "/" . $image; // Generate file URL
                                                    $company_id = basename($company_dir); // Extract the company ID
                                                    $company_data = $this->Sitefunction->fetchData("companies", array('company_id' => $company_id, 'deleted_at' => '0000-00-00 00:00:00'), "company_id,company_name")[0] ?? '';
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $id; ?></td>
                                                        <td><img src="<?php echo $file_url; ?>" alt="<?php echo $filename; ?>" style="width:100px; height:auto;"></td>
                                                        <td><?php echo $filename; ?></td>
                                                        <td><?php echo $company_data->company_name; ?></td>
                                                        <td class="text-center">
                                                            <div class="dropdown">
                                                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="custom-dropdown">
                                                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                                                </a>
                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                    <a class="dropdown-item" href="<?php echo $file_url; ?>" target="_blank" rel="noopener noreferrer"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg" alt="View"> View </a>
                                                                    <a class="dropdown-item delete-image" href="javascript:void(0)" data-filename="<?php echo $filename; ?>" data-company-id="<?php echo $company_id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" alt="Delete"> Delete </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    $id++;
                                                }
                                            }
                                        }
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No company directories with module logos found.</td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">Base directory does not exist.</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $(document).ready(function(){
        initDataTable();
        $("#company_id").select2({
            placeholder: "Select Company",
            width: '100%'
        });
    });

    function initDataTable() {
        if ($('#company_filter_wrapper').length) {
            $('body').append($('#company_filter_wrapper').hide());
        }

        if ($.fn.DataTable.isDataTable('#sample_1')) {
            $('#sample_1').DataTable().destroy();
        }
        $('#sample_1').DataTable({
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: [0, 2, 3]
                    }
                }
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 10,
            "drawCallback": function( settings ) {
                var $wrapper = $('#sample_1_wrapper');
                var $footer = $wrapper.children('.sf-dt-footer').first();
                if (!$footer.length) {
                    $footer = $('<div class="sf-dt-footer" aria-label="Table pagination"></div>');
                    $wrapper.append($footer);
                }

                var $meta = $footer.children('.sf-dt-footer__meta').first();
                if (!$meta.length) {
                    $meta = $('<div class="sf-dt-footer__meta"></div>');
                    $footer.prepend($meta);
                }

                $wrapper.children('.dataTables_length').appendTo($meta);
                $wrapper.children('.dataTables_info').appendTo($meta);
                $wrapper.children('.dataTables_paginate').appendTo($footer);

                var $dtButtons = $wrapper.find('.dt-buttons');
                if ($dtButtons.length && !$('#company_filter_wrapper').parent().hasClass('dt-buttons')) {
                    if ($('#company').data('select2')) {
                        $('#company').select2('destroy');
                    }
                    $dtButtons.prepend($('#company_filter_wrapper').show());
                    $("#company").select2({
                        placeholder: "Select Company",
                        width: '100%'
                    }).on('change', function() {
                        filterImages();
                    });
                }
            },
            "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
            "bSort":false,
            "initComplete": function() {
                $('#module-images-container').fadeIn(200);
                setTimeout(function(){
                    var table = $('#sample_1').DataTable();
                    table.columns.adjust();
                }, 100);
            }
        });
    }
</script>
<script>
$(document).on('click', '.delete-image', function () {
    var filename = $(this).data('filename');
    var company_id = $(this).data('company-id');
    
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to delete this image?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: site_url + 'admin/settings/ModuleImageController/deleteModuleLogo',
                type: 'POST',
                data: { 
                    filename: filename,
                    company_id: company_id 
                },
                dataType: 'json',
                success: function (response) {
                    if (response && response.success) {
                        Swal.fire(
                            'Deleted!',
                            response.message || 'The image has been deleted.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire(
                            'Error!',
                            response.message || 'Failed to delete the image.',
                            'error'
                        );
                    }
                },
                error: function (xhr, status, error) {
                    Swal.fire(
                        'Error!',
                        'An error occurred while deleting the image.',
                        'error'
                    );
                }
            });
        }
    });
});
</script>

<script type="text/javascript">
    $(document).ready(function(){
        const urlParams = new URLSearchParams(window.location.search);
        const companyIdFromUrl = urlParams.get('company_id');
        if (companyIdFromUrl) {
            $('#company').val(companyIdFromUrl);
            filterImages();
        }

        $('#company').change(function () {
            filterImages();
        });
    });

    function filterImages() 
    {
        const companyId = $('#company').val();
        if (companyId) {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('company_id', companyId);
            window.history.pushState({}, '', currentUrl);

            $.ajax({
                url: site_url + 'admin/settings/ModuleImageController/fetchImages',
                type: 'POST',
                data: { company_id: companyId },
                success: function (response) {
                    if ($('#company_filter_wrapper').length) {
                        $('body').append($('#company_filter_wrapper').hide());
                    }

                    if ($.fn.DataTable.isDataTable('#sample_1')) {
                        $('#sample_1').DataTable().clear().destroy();
                    }
                    
                    $('#sample_1 tbody').html(response);
                    initDataTable();
                },
                error: function () {
                    alert('Failed to fetch images. Please try again.');
                }
            });
        } else {
            $('#sample_1 tbody').html('<tr><td colspan="5" class="text-center">Please select a company to view images.</td></tr>');
        }
    }

    // Custom delegated dropdown toggler
    $(document).on('click', '[data-toggle="custom-dropdown"]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $parent = $(this).parent('.dropdown');
        var $menu = $parent.find('.dropdown-menu');
        
        // Close other open dropdowns
        $('.dropdown-menu').not($menu).removeClass('show');
        $('.dropdown').not($parent).removeClass('show');
        
        // Toggle current
        $parent.toggleClass('show');
        $menu.toggleClass('show');
    });

    // Close dropdowns when clicking outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.dropdown').length) {
            $('.dropdown-menu').removeClass('show');
            $('.dropdown').removeClass('show');
        }
    });
</script>