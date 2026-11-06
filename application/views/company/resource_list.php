<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    /* Global font override for resource section */
    .company-header-container,
    .company-table-portlet,
    #sample_1,
    .company-active-tab,
    .company-inactive-tab,
    .company-add-btn {
        font-family: 'Outfit', sans-serif !important;
    }

	.form-check-input{
		margin-left: 0;
	}

	/* Custom Twin Header styles to match screenshot layout exactly */
    .company-header-container {
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        padding: 20px 24px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
    }
    .company-active-tab {
        background-color: #5670F1 !important;
        border: 1px solid transparent !important;
        color: #FFFFFF !important;
        padding: 10px 20px !important;
        border-radius: 4px !important;
        font-weight: 400 !important;
        font-size: 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    .company-active-tab img {
        filter: brightness(0) invert(1) !important;
    }
    .company-inactive-tab {
        background-color: #F8FAFC !important;
        border: 1px solid transparent !important;
        color: #6C7D91 !important;
        padding: 10px 20px !important;
        border-radius: 4px !important;
        font-weight: 400 !important;
        font-size: 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    .company-inactive-tab img {
        filter: grayscale(100%) opacity(0.6) !important;
    }
    .company-inactive-tab:hover {
        background-color: #E9ECF8 !important;
        border-color: transparent !important;
        color: #5670F1 !important;
    }
    .company-inactive-tab:hover img {
        filter: none !important;
    }
    .company-add-btn {
        background-color: #E9ECF8 !important;
        border: 1px solid #B0C4DE !important;
        color: #1F4C7E !important;
        padding: 10px 24px !important;
        border-radius: 14px !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    .company-add-btn:hover {
        background-color: #DDE2F5 !important;
        border-color: #5670F1 !important;
        color: #1F4C7E !important;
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

    .company-back-btn {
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
    .company-back-btn:hover {
        background-color: #EFF6FF !important;
        border-color: #1D4ED8 !important;
        color: #1D4ED8 !important;
        text-decoration: none !important;
    }

    /* Table custom overrides matching reference */
    .company-table-portlet {
        background-color: #FFFFFF !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        padding: 24px !important;
        margin-top: 24px !important;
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

    /* Circular action buttons in table rows */
    .table-action-circle {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 32px !important;
        height: 32px !important;
        border-radius: 50% !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        color: #6C7D91 !important;
        font-size: 16px !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
        cursor: pointer !important;
        padding: 0 !important;
    }
    .table-action-circle:hover {
        background-color: #F0F4FF !important;
        border-color: #5670F1 !important;
        color: #5670F1 !important;
    }
    .table-action-circle i {
        font-size: 16px !important;
        line-height: 1 !important;
    }

    /* Action edit/delete button styling override */
    .table-action-circle.btn-red-outline {
        background-color: #FDEAE9 !important;
        border: 1px solid #F8B4B4 !important;
        color: #E72B2B !important;
    }
    .table-action-circle.btn-red-outline:hover {
        background-color: #FBD5D5 !important;
        border-color: #E72B2B !important;
        color: #C81E1E !important;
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
        /* // @shiv-shankar - UI change stacking search and Excel full width like the module images list */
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
	button.deleteAllBtn{
		float: right;
	}
	.dataTables_wrapper{
		margin-top:0 !important;
	}
</style>
<div class="m-content">
	<div class="row">
        <div class="col-md-12">
            <!-- Header Container -->
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container">
                <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; flex-direction: column;">
                        <h1 class="main-page-title" style="margin: 0 0 2px 0 !important; font-size: 20px !important; font-weight: 600 !important;">
                            <?=$company_data->company_name;?> / <?=(!empty($resource_type) && $resource_type == 'active' ? 'Active' : 'Deleted');?> Locations
                        </h1>
                        <p class="main-page-desc" style="margin: 0 !important; font-size: 13px !important; color: #64748B !important;">View and manage the locations configured for this organization.</p>
                    </div>
                    <div>
                        <a href="<?= site_url() ;?>admin/company/list" class="company-back-btn">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-top: -1px;"><polyline points="15 18 9 12 15 6"></polyline></svg> Back
                        </a>
                    </div>
                </div>
            </div>

            <!-- Table Portlet -->
            <div class="m-portlet m-portlet--mobile bg-white company-table-portlet" id="resource-table-container" style="display: none;">
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="m-portlet__body">
					<!--begin: Datatable -->
					<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>     
								<th style="width: 60px;">
									S.No
								</th>
								<th>
									Location Name
								</th>
								<th>
									Table Name
								</th>
								<?php if($resource_type == 'active') : ?>
									<th> Last Active </th>
								<?php endif; ?>
								<th>
									<?php if($resource_type == 'active') {
										echo "CreatedAt";
									}else{
										echo "DeletedAt";
									} ?>
								</th>
								<th class="text-center" style="width: 100px;">
									Action
								</th>
								<?php if($resource_type == 'deleted') : ?>
									<th style="width: 250px;"><input type="checkbox" id="select_all" name="select_all" value="1"><label for="select_all">&nbsp;Select All</label>&nbsp;&nbsp;Delete Selected</th>
								<?php endif; ?>
							</tr>
						</thead>
						<tbody>
							<?php
								if($location_list !=''){
									$j = 0;
									foreach ($location_list as $key => $row) {
										$j++;
										$tablename = "plc_floattable_".$row->location_id;
							?>
							<tr>   
								<td>
									<?=$j;?>
								</td>
								<td>
									<?=$row->location_name;?>
								</td>
								<td>
									<?=$tablename;?>
								</td>
								<?php if($resource_type == 'active') : ?>
								<td>
									<?php
										$last_sheen = array(); 
										if($this->db->table_exists($tablename)){
											$last_sheen = $this->db->query("SELECT created_at FROM ".$tablename." ORDER BY created_at DESC LIMIT 1")->row(); 
										} ?> 
										<?=(!empty($last_sheen) ? $last_sheen->created_at : '');?>
								</td>
								<?php endif; ?>
								<td>
									<?php if($resource_type == 'active') {
										echo date("d,M,Y",strtotime($row->created_at));
									}else{
										echo date("d,M,Y",strtotime($row->deleted_at));
									} ?>
								</td>
								<td class="text-center">
									<?php if($resource_type == 'deleted') : ?>
										<a class="table-action-circle btn-red-outline" href="<?=site_url();?>admin/company/CompanyController/deleteResources/<?=$row->location_id;?>?company_id=<?=$company_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o" title="Delete"></i></a>
									<?php endif; ?>

									<?php if($resource_type == 'active') : ?>
										<a class="table-action-circle btn-red-outline" href="<?=site_url();?>admin/company/CompanyController/updateResourceStatus/<?=$row->location_id;?>?company_id=<?=$company_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o" title="Delete"></i></a>
									<?php endif; ?>
								</td>
								<?php if($resource_type == 'deleted') : ?>
								<td>
									<input type="checkbox" class="resource_checked" value="<?=$row->location_id;?>" name="resource_id[]" >
								</td>
								<?php endif; ?>
							</tr>
							<?php
									}
								}
							?>
						</tbody>
					</table>
					<!--end: Datatable -->
					<?php if($resource_type == 'deleted') : ?>
					<div class="mt-4" style="border-top: 1px solid #E1E2E9; padding-top: 20px;">
						<span style="color: red; font-weight: 500;">Note : Data recovery is not Possible after Deletion of selected resources in any case.</span>
						<button class="btn btn-blueButton deleteAllBtn">Delete Resources</button>
					</div>
					<?php endif; ?>
				</div>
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
						columns: ':not(:last-child)' // Export all columns except Action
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
			"bSort": false,
			"initComplete": function() {
				$('#resource-table-container').fadeIn(200);
				setTimeout(function(){
					var table = $('#sample_1').DataTable();
					table.columns.adjust();
				}, 100);
			}
		});

		$('#select_all').change(function(){
			if(this.checked){
				$(".resource_checked").prop('checked', true);
			}else{
				$(".resource_checked").prop('checked', false);
			}
		});

		$(".deleteAllBtn").on("click", function(){
			var confirm_action = confirm('Are you sure want to delete?');
			if(confirm_action){
				var deleteStatus = false;
				var resource_ids = [];
				$('input[name="resource_id[]"]:checked').each(function() {
				   resource_ids.push(this.value);
				   deleteStatus = true;
				});
				if(deleteStatus == true){
					$.ajax({
						type: 'get',
						url: site_url+"admin/company/CompanyController/deleteMultipleResources",
						data: {resource_ids:resource_ids},
						success: function (data) {
							location.reload();
						}
					});
				}else{
					alert('Please select checkbox to delete Resource!');
				}
			}
		});
	});
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
