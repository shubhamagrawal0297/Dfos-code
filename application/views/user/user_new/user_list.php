<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    /* Global font override for user section */
    .user-table-portlet,
    #sample_1 {
        font-family: 'Outfit', sans-serif !important;
    }

	.form-check-input{
		margin-left: 0;
	}
    .select2-dropdown {z-index: 1050 !important;}

    /* Table custom overrides matching reference */
    .user-table-portlet {
        background-color: #FFFFFF !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        padding: 24px !important;
        /* margin-top: 24px !important; */
    }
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
    #sample_1_wrapper button.dt-button.buttons-excel,
    #sample_1_wrapper button.dt-button.buttons-pdf {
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
    #sample_1_wrapper button.dt-button.buttons-excel:hover,
    #sample_1_wrapper button.dt-button.buttons-pdf:hover {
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

    .user-header-container .btn-twin-header {
        gap: 16px;
    }
    /* // @shiv-shankar - UI change spacing the user company filter so it lines up with search and Excel */
    .user-filter-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .user-filter-select {
        width: 260px;
        max-width: 100%;
    }
    .user-filter-select .select2-container {
        width: 100% !important;
        display: block !important;
    }
    .user-filter-select .select2-container--default .select2-selection--single {
        height: 40px !important;
        border: 1px solid #DBE3EE !important;
        border-radius: 10px !important;
        display: flex !important;
        align-items: center !important;
    }
    .user-filter-select .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        padding-left: 14px !important;
        padding-right: 30px !important;
        color: #334155 !important;
    }
    .user-filter-select .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
        right: 6px !important;
    }
    @media (max-width: 767px) {
        /* // @shiv-shankar - UI change stacking the user filters so the page stays usable on small screens */
        .user-header-container .btn-twin-header,
        .user-filter-row,
        .user-filter-actions {
            width: 100%;
        }
        .user-filter-row {
            width: 100%;
            margin-top: 4px;
        }
        .user-filter-select {
            width: 100%;
            margin-bottom: 0;
        }
        .user-filter-actions {
            display: flex;
            gap: 12px;
        }
        .user-filter-actions .btn {
            flex: 1 1 auto;
            margin-right: 0 !important;
        }
        /* // @shiv-shankar - UI change stacking search, filters, and Excel full width like the module images list */
        #sample_1_wrapper .dt-buttons {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            float: none !important;
            align-items: stretch !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        #sample_1_wrapper button.dt-button.buttons-excel,
        #sample_1_wrapper button.dt-button.buttons-pdf {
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
    .dataTables_scroll {
        overflow: hidden !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        margin-top: 15px !important;
        background-color: #FFFFFF !important;
    }
    .dataTables_scrollHead {
        background-color: #F8FAFC !important;
        border-bottom: none !important;
    }
    .dataTables_scrollHead table {
        border-bottom: none !important;
        margin-bottom: 0 !important;
    }
    .dataTables_scrollHead table.dataTable {
        border-bottom: none !important;
    }
    table.dataTable.no-footer {
        border-bottom: none !important;
    }
    .dataTables_scrollBody {
        overflow-x: auto !important;
        border-bottom: none !important;
        border-top: none !important;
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

    /* Hide native select to prevent double border and double arrow issues */
    select.select2-hidden-accessible {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        width: 0 !important;
        height: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        position: absolute !important;
    }

    /* Select2 styling for the filter header */
    .select2-container--default .select2-selection--single {
        border: 1px solid #DBE3EE !important;
        border-radius: 10px !important;
        height: 40px !important;
        display: flex !important;
        align-items: center !important;
        background-color: #FFFFFF !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        color: #1F2937 !important;
        font-size: 14px !important;
        padding-left: 14px !important;
        padding-right: 30px !important;
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94A3B8 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
        right: 12px !important;
    }

    /* Styling for Apply / Reset buttons in filter */
    #btn-filter {
        background-color: #5670F1 !important;
        border-color: transparent !important;
        font-weight: 500 !important;
        padding: 8px 24px !important;
        font-size: 14px !important;
        height: 40px !important;
        border-radius: 10px !important;
        color: #FFFFFF !important;
        transition: all 0.2s ease !important;
    }
    #btn-filter:hover {
        background-color: #435cd1 !important;
    }
    #btn-reset {
        background-color: #F8FAFC !important;
        border-color: #E2E8F0 !important;
        font-weight: 500 !important;
        padding: 8px 24px !important;
        font-size: 14px !important;
        height: 40px !important;
        border-radius: 10px !important;
        color: #6C7D91 !important;
        transition: all 0.2s ease !important;
    }
    #btn-reset:hover {
        background-color: #E9ECF8 !important;
        color: #5670F1 !important;
    }
    .main-page-title {
        font-family: 'Outfit', sans-serif !important;
        font-weight: 600 !important;
        font-size: 20px !important;
        color: #0F172A !important;
        margin-bottom: 2px !important;
    }
    .main-page-desc {
        font-family: 'Outfit', sans-serif !important;
        font-size: 13px !important;
        color: #64748B !important;
        margin-bottom: 0 !important;
    }
    .user-header-container {
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        padding: 20px 24px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        font-family: 'Outfit', sans-serif !important;
    }

    /* Premium Map Company Button styling */
    #sample_1 .mapCompany {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #E9ECF8 !important;
        color: #1F4C7E !important;
        font-weight: 500 !important;
        font-size: 12px !important;
        padding: 6px 14px !important;
        border-radius: 8px !important;
        border: 1px solid #B0C4DE !important;
        text-transform: none !important;
        transition: all 0.2s ease !important;
        cursor: pointer !important;
        box-shadow: none !important;
        height: auto !important;
        width: auto !important;
    }
    #sample_1 .mapCompany:hover {
        background-color: #DDE2F5 !important;
        border-color: #5670F1 !important;
        color: #1F4C7E !important;
    }

    /* Modal Premium styling */
    #mapCompanyModel .modal-content {
        border-radius: 14px !important;
        border: none !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important;
        font-family: 'Outfit', sans-serif !important;
    }
    #mapCompanyModel .modal-header {
        padding: 20px 24px !important;
        border-bottom: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        border-top-left-radius: 14px !important;
        border-top-right-radius: 14px !important;
    }
    #mapCompanyModel .modal-title {
        font-size: 16px !important;
        font-weight: 600 !important;
        color: #0F172A !important;
    }
    #mapCompanyModel .modal-body {
        padding: 24px !important;
        background-color: #FFFFFF !important;
        border-bottom-left-radius: 14px !important;
        border-bottom-right-radius: 14px !important;
    }
    #mapCompanyModel .close {
        background-color: #F1F5F9 !important;
        border-radius: 8px !important;
        padding: 8px !important;
        margin: -4px -4px -4px auto !important;
        opacity: 0.8 !important;
        transition: all 0.2s ease !important;
    }
    #mapCompanyModel .close:hover {
        background-color: #E2E8F0 !important;
        opacity: 1 !important;
    }
    .dataTables_wrapper{
		margin-top:0 !important;
	}
</style>
<div class="m-content">

    <!-- Page Header Card with title/description on left and filters on right -->
    <div class="row mb-0 bg-white ml-0 mr-0 user-header-container">
        <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
            <div style="display: flex; flex-direction: column;">
                <h1 class="main-page-title">User List</h1>
                <p class="main-page-desc">Configure enterprise user settings, mapping, and administrative roles.</p>
            </div>
            <div class="user-filter-row">
                <div class="user-filter-select">
                    <select class="form-control m-input" id="company_id">
                        <option value=""></option>
                        <?php if(!empty($company_list)) : ?>
                            <?php foreach ($company_list as $key => $value) : ?>
                            <option value="<?=$value->company_id;?>"><?=$value->company_id;?> - <?=$value->company_name;?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="user-filter-actions" style="display: flex;">
                    <button type="button" id="btn-filter" class="btn btn-primary" style="margin-right: 16px;">Apply</button>
                    <button type="button" id="btn-reset" class="btn btn-default">Reset</button>
                </div>
            </div>
        </div>
    </div>

	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile bg-white user-table-portlet" id="user-table-container" style="display: none;">
                <?php $this->load->view("layout/flash_messages"); ?>
                <div class="m-portlet__body">
					<!--begin: Datatable -->
					<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>     
								<th title="Field #2">Sr No.</th>
		                        <th title="Field #2">User Id</th>
		                        <th title="Field #2">Company Name</th>
                                <th>First Name</th>
		                        <th>Last Name</th>
		                        <th>Email</th>
                                <th>User Type</th>
                                <th>User Role</th>
                                <th>Gender</th>
								<th>Created At</th>
                                <th>Company Mapping</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable -->
				</div>
            </div>
        </div>
    </div>
</div>


<!-- Modal //@kiran@25032025#ssoMultiEmail -->
<div class="modal fade" id="mapCompanyModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">User Company Mapping - <span id="user_id_email"></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="map-companydiv"></div>
      </div>
    </div>
  </div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style>
    div.dt-buttons{
        right: 0 !important;
        
    }
    button.dt-button{
        margin-right : 0 !important;
    }
</style>
<script type="text/javascript">
    $(document).ready(function(){
        // @shiv-shankar - UI change making the user company filter fill its row on every screen size
        $("#company_id").select2({placeholder:"Select Company", width: "100%"});
        
        // filter table structure
        table = $('#sample_1').DataTable({ 
            "processing": true,
            "serverSide": true, 
            "order": [],
            "dom": 'fBrtlip',
            "scrollX": true,
            "buttons": [
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                    }
                }
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            "pageLength": 10,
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
            },
            "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
            "bSort": false,
            "ajax": {
                "url": site_url+"admin/company/CompanyController/get_users/",
                "type": "GET",
                "data": function ( data ) {
                    data.company_id = $('#company_id').val();
                }
            },
            "columnDefs": [{ 
                "targets": [ 0 ], 
                "orderable": false, 
            },],
            "initComplete": function() {
                $('#user-table-container').fadeIn(200);
                setTimeout(function(){
                    var table = $('#sample_1').DataTable();
                    table.columns.adjust();
                }, 100);
            }
        });
        $('#btn-filter').click(function(){
            table.ajax.reload();  
        });
        $('#btn-reset').click(function(){
            $("#company_id").val(null).trigger("change");
            table.ajax.reload();
        });
    });
</script>

<script>
    //@kiran@25032025#ssoMultiEmail
    $(document).ready(function() {
        $("#sample_1").on("click", ".mapCompany", function(e){
            e.preventDefault();
            var user_id = $(this).attr("rel");
            let userEmail = $(this).data('email'); // Use `data-email` instead of `data-rel`
            $.ajax({
                type: 'get',
                url: site_url+'admin/company/CompanyController/mapCompanyView',
                data:{id:user_id},
                success:function(data){
                    $(".map-companydiv").html(data);
                    $("#mapCompanyModel").find('#user_id_email').text(userEmail);
                    $("#mapCompanyModel").modal('show'); // Show modal using Bootstrap's method
                }
            });
        });
    });
</script>
