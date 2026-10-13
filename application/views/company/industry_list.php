<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    /* Global font override for industry section */
    .industry-table-portlet,
    #sample_1 {
        font-family: 'Outfit', sans-serif !important;
    }

	.form-check-input{
		margin-left: 0;
	}

    /* Table custom overrides matching reference */
    .industry-table-portlet {
        background-color: #FFFFFF !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        padding: 24px !important;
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

    @media (max-width: 767px) {
        #sample_1_filter {
            float: none !important;
            text-align: center !important;
            margin-bottom: 10px !important;
        }
        #sample_1_wrapper .dt-buttons {
            float: none !important;
            display: flex !important;
            justify-content: center !important;
            margin-bottom: 10px !important;
        }
        #sample_1_filter input {
            width: 100% !important;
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

    div.dt-buttons{
        right: 0 !important;
    }
    button.dt-button{
        margin-right : 0 !important;
    }
    .dataTables_wrapper{
		margin-top:0 !important;
	}

    .company-header-container {
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        padding: 20px 24px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        font-family: 'Outfit', sans-serif !important;
    }

    /* Add Industry form card styling */
    .add-industry-card {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important;
        padding: 32px !important;
        margin-bottom: 30px !important;
        font-family: 'Outfit', sans-serif !important;
    }

    .add-industry-card .m-portlet__head {
        border-bottom: none !important;
        height: auto !important;
        padding: 0 0 20px 0 !important;
    }

    .add-industry-card .m-portlet__head-title h3 {
        font-family: 'Outfit', sans-serif !important;
        font-weight: 600 !important;
        font-size: 18px !important;
        color: #0F172A !important;
        margin: 0 !important;
    }

    .add-industry-card .m-portlet__body {
        padding: 0 !important;
    }

    .add-industry-card label {
        font-family: 'Outfit', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        margin-bottom: 8px !important;
    }

    .add-industry-card .form-control {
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

    .add-industry-card .form-control:focus {
        border-color: #3B82F6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
        outline: none !important;
    }

    /* Form buttons */
    .add-industry-card .addNewRow {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        background-color: #E9ECF8 !important;
        border: 1px solid #B0C4DE !important;
        color: #1F4C7E !important;
        padding: 10px 20px !important;
        border-radius: 8px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
    }

    .add-industry-card .addNewRow:hover {
        background-color: #DDE2F5 !important;
        border-color: #5670F1 !important;
        color: #1F4C7E !important;
        text-decoration: none !important;
    }

    .add-industry-card .btn-success {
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

    .add-industry-card .btn-success:hover {
        background-color: #445cc7 !important;
    }

    .add-industry-card .btn-secondary {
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

    .add-industry-card .btn-secondary:hover {
        background-color: #F8FAFC !important;
        color: #475569 !important;
        border-color: #CBD5E1 !important;
    }

    .add-industry-card .is-invalid-custom {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
    }

    .add-industry-card .invalid-feedback-custom {
        color: #ef4444 !important;
        font-size: 12px !important;
        margin-top: 6px !important;
        display: block !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
    }
</style>
<div class="m-content">
	<div class="row">
        <div class="col-md-12">
            <!-- Header Section -->
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container" style="margin-bottom: 24px !important;">
                <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; flex-direction: column;">
                        <h1 class="main-page-title" style="margin: 0 0 2px 0 !important; font-size: 20px !important; font-weight: 600 !important; font-family: 'Outfit', sans-serif !important; color: #0F172A !important;">Industry Add</h1>
                        <p class="main-page-desc" style="margin: 0 !important; font-size: 13px !important; color: #64748B !important; font-family: 'Outfit', sans-serif !important;">Manage industry classifications for enterprise profiles.</p>
                    </div>
                </div>
            </div>

            <div class="m-portlet m-portlet--tab add-industry-card">
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url();?>admin/industry/add" method="post" id="industryForm" novalidate>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php
						if(isset($industry_id) && $industry_id){
					?>
					<input type="hidden" name="industry_id" value="<?=$industry_id;?>">
					
					<?php } ?>
					
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12 industryAdd">
								
								<div class="col-md-12">
									<div class="form-group">
										<label>Industry Name</label>
										<input class="form-control m-input" type="text" placeholder="Industry name" name="industry_name[]" data-current="<?=isset($industry_id) && !empty($edit_data) ? htmlspecialchars($edit_data->industry_name, ENT_QUOTES) : "";?>" value="<?=isset($industry_id) && !empty($edit_data) ? htmlspecialchars($edit_data->industry_name, ENT_QUOTES) : "";?>" required="">
									</div>
								</div>
								
							</div>
						</div>


						<div class="m-portlet__foot pl-0 pr-0 pb-0" style="border-top: 1px solid #E2E8F0 !important; padding: 20px 0 0 0 !important; margin-top: 24px !important; background: transparent !important;">
							<div class="row">
								<div class="col-8 text-left" style="display: flex; align-items: center;">
									<?php if(empty($edit_data)){ ?>
									<strong style="cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1F4C7E" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; vertical-align: middle;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>Add New Value
									</strong>
									<?php } ?>
								</div>
								<div class="col-4 text-right">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
									<a href="<?=site_url();?>admin/industry/list" class="btn btn-secondary"> Cancel</a>
								</div>
							</div>
						</div>
						
					</div>
				</form>
            </div>
        </div>
    </div>

	<!-- Table Portlet -->
	<div class="m-portlet m-portlet--mobile bg-white industry-table-portlet" id="industry-table-container" style="display: none;">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr> 
						<th>
							Id
						</th>
                        <th title="Field #2">
							Industry Name
						</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($industry_list !=''){
							foreach ($industry_list as $key => $value) {
					?>
					<tr> 
						<td>
							<?=$value->industry_id;?>
						</td>  
						<td>
							<?=$value->industry_name;?>
						</td>
						
						<td class="text-center">
							<div class="dropdown">
								<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
									<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
								</a>
								<div class="dropdown-menu dropdown-menu-right">
									<a class="dropdown-item" href="<?=site_url();?>admin/industry/list?industry_id=<?=$value->industry_id;?>"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg" alt="Edit"> Edit </a>
									<a class="dropdown-item" href="<?=site_url();?>admin/industry/delete?industry_id=<?=$value->industry_id;?>" onclick="return confirm('Are you sure you want to delete this industry')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" alt="Delete"> Delete </a>
								</div>
							</div>
						</td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>
<div class="modal fade" id="ajax_data_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Cron User Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="ajax_data_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	$(document).ready(function(){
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
						columns: [0, 1]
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
			},
			"lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
			"bSort":false,
			"initComplete": function() {
				$('#industry-table-container').fadeIn(200);
				setTimeout(function(){
					var table = $('#sample_1').DataTable();
					table.columns.adjust();
				}, 100);
			}
		});
	});

    <?php
    $existing_industries = array();
    if (!empty($industry_list)) {
        foreach ($industry_list as $ind) {
            $existing_industries[] = array(
                'id' => (string)$ind->industry_id,
                'name' => trim(preg_replace('/\s+/', ' ', (string)$ind->industry_name))
            );
        }
    }
    ?>
    var existingIndustries = <?= json_encode($existing_industries); ?>;
    var currentIndustryId = '<?= isset($industry_id) ? (string)$industry_id : ""; ?>';

    function isDuplicateIndustry(val, currentId) {
        var norm = $.trim(val).replace(/\s+/g, ' ').toLowerCase();
        if (!norm) return false;
        for (var i = 0; i < existingIndustries.length; i++) {
            var item = existingIndustries[i];
            if (currentId && String(item.id) === String(currentId)) {
                continue;
            }
            var itemNorm = (item.name || '').replace(/\s+/g, ' ').toLowerCase();
            if (itemNorm === norm) {
                return true;
            }
        }
        return false;
    }

    var j = 1;
    $(".addNewRow").on("click", function (){
    	j++;
    	var rowHtml = '<div class="col-md-12"><div class="form-group"><input class="form-control m-input" type="text" placeholder="Industry name" name="industry_name[]" required=""></div></div>';
    	$(".industryAdd").append(rowHtml);
    });

    // Real-time clearance of validation error on typing
    $(document).on("input", 'input[name="industry_name[]"]', function () {
        var $input = $(this);
        var val = $.trim($input.val());
        var $formGroup = $input.closest(".form-group");
        if (val.length > 0 && !isDuplicateIndustry(val, currentIndustryId)) {
            $input.removeClass("is-invalid-custom");
            $formGroup.find(".invalid-feedback-custom").remove();
        }
    });

    // On blur, immediately show error if whitespace only or already exists
    $(document).on("blur", 'input[name="industry_name[]"]', function () {
        var $input = $(this);
        var rawVal = $input.val() || '';
        var trimmed = $.trim(rawVal);
        var $formGroup = $input.closest(".form-group");
        if (rawVal.length > 0 && trimmed.length === 0) {
            $input.addClass("is-invalid-custom");
            $formGroup.find(".invalid-feedback-custom").remove();
            $formGroup.append('<div class="invalid-feedback-custom">Industry name cannot be whitespace only.</div>');
        } else if (trimmed.length > 0 && isDuplicateIndustry(trimmed, currentIndustryId)) {
            $input.addClass("is-invalid-custom");
            $formGroup.find(".invalid-feedback-custom").remove();
            $formGroup.append('<div class="invalid-feedback-custom">This industry name already exists.</div>');
        }
    });

    // Form submit validation for Industry Name inputs
    $("#industryForm").on("submit", function (e) {
        var isValid = true;
        var $firstInvalid = null;
        var seenNames = {};

        $(this).find('input[name="industry_name[]"]').each(function () {
            var $input = $(this);
            var rawVal = $input.val() || '';
            var trimmed = $.trim(rawVal);
            var norm = trimmed.replace(/\s+/g, ' ').toLowerCase();
            var $formGroup = $input.closest(".form-group");

            $formGroup.find(".invalid-feedback-custom").remove();
            $input.removeClass("is-invalid-custom");

            if (rawVal.length === 0) {
                isValid = false;
                $input.addClass("is-invalid-custom");
                $formGroup.append('<div class="invalid-feedback-custom">Please enter industry name.</div>');
                if (!$firstInvalid) {
                    $firstInvalid = $input;
                }
            } else if (trimmed.length === 0) {
                isValid = false;
                $input.addClass("is-invalid-custom");
                $formGroup.append('<div class="invalid-feedback-custom">Industry name cannot be whitespace only.</div>');
                if (!$firstInvalid) {
                    $firstInvalid = $input;
                }
            } else if (isDuplicateIndustry(trimmed, currentIndustryId)) {
                isValid = false;
                $input.addClass("is-invalid-custom");
                $formGroup.append('<div class="invalid-feedback-custom">This industry name already exists.</div>');
                if (!$firstInvalid) {
                    $firstInvalid = $input;
                }
            } else if (seenNames[norm]) {
                isValid = false;
                $input.addClass("is-invalid-custom");
                $formGroup.append('<div class="invalid-feedback-custom">Duplicate industry name entered.</div>');
                if (!$firstInvalid) {
                    $firstInvalid = $input;
                }
            } else {
                seenNames[norm] = true;
                // Trim value before submission
                $input.val(trimmed);
            }
        });

        if (!isValid) {
            e.preventDefault();
            e.stopPropagation();
            if ($firstInvalid) {
                $firstInvalid.focus();
            }
            return false;
        }

        if (typeof window.getCsrfHash === 'function') {
            var hash = window.getCsrfHash();
            var $csrf = $(this).find('input[name="csrf_token"], input[name="<?= $this->security->get_csrf_token_name(); ?>"]');
            if ($csrf.length) {
                $csrf.val(hash);
            }
        }
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
