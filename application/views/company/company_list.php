<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
$this->load->view('layout/home_nav_loader');
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    /* Global font override for company section */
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
	.plusIcon{
        float: right;
        margin-top: 23px;
        margin-right: 5px;
        cursor:pointer;
    }
	/* @maulik@27092024 ## confirmation popup */
	.swal2-icon.swal2-warning {
       	font-size: 14px !important;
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
        /* // @shiv-shankar - UI change setting a consistent 48px header height on the company list table */
        height: 48px !important;
        padding: 8px 12px !important;
        vertical-align: middle !important;
        box-sizing: border-box !important;
    }
    /* // @shiv-shankar - UI change hiding the duplicate scroll header so it does not add extra table height */
    #sample_1_wrapper .dataTables_scrollBody thead th {
        height: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        border: 0 !important;
        line-height: 0 !important;
        font-size: 0 !important;
    }
    #sample_1_wrapper tbody td {
        /* // @shiv-shankar - UI change setting every company list row to the same 48px height */
        height: 48px !important;
        padding: 8px 12px !important;
        line-height: 20px !important;
        vertical-align: middle !important;
        box-sizing: border-box !important;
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

    /* Resources View button style */
    .resources-view-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 32px !important;
        height: 32px !important;
        border-radius: 8px !important;
        border: 1px solid #E1E2E9 !important;
        background-color: #F8FAFC !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
        cursor: pointer !important;
    }
    .resources-view-btn:hover {
        background-color: #E9ECF8 !important;
        border-color: #5670F1 !important;
    }
    .resources-view-btn img {
        width: 16px !important;
        height: 16px !important;
    }

    .rs-active{
        border-color: #5670F1 !important;
        color: #1737d8ff !important;
        font-weight: 500 !important;
    }

    .resources-view-btn--disabled {
        color: #64748B !important;
        border-color: #E2E8F0 !important;
        background-color: #F8FAFC !important;
        cursor: default !important;
    }
    .resources-view-btn--disabled:hover {
        background-color: #F8FAFC !important;
        border-color: #E2E8F0 !important;
        color: #64748B !important;
    }

    /* Badge styling for count metrics */
    .badge-count-blue {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 4px 10px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        border-radius: 12px !important;
        background-color: #E9ECF8 !important;
        color: #1F4C7E !important;
        min-width: 28px !important;
    }
    .badge-count-red {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 4px 10px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        border-radius: 12px !important;
        background-color: #FDEAE9 !important;
        color: #E72B2B !important;
        min-width: 28px !important;
    }

    /* Company Logo Thumbnail Styling */
    /* // @shiv-shankar - UI change shrinking the company logo so it fits the consistent row height */
    .company-logo-avatar {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        background-color: #F8FAFC;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .company-logo-avatar img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .company-logo-avatar-placeholder {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        background-color: #F8FAFC;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #A0AEC0;
        font-size: 20px;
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
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex-wrap: wrap !important;
        max-width: 100% !important;
        margin-left: auto !important;
        float: none !important;
        padding: 0 !important;
    }

    /* @Nilesh@15102026## - Keep company-list page buttons from overlapping on narrow screens */
    .sf-dt-footer .dataTables_paginate ul.pagination {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 6px !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        white-space: normal !important;
        list-style: none !important;
        float: none !important;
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
        flex: 0 0 auto !important;
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
        position: static !important;
    }

    .sf-dt-footer .dataTables_paginate li.paginate_button a {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-sizing: border-box !important;
        float: none !important;
        position: static !important;
        min-width: 36px !important;
        height: 36px !important;
        margin: 0 !important;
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
        /* @Nilesh@15102026## - Stack company-list pagination so buttons stay readable on mobile */
        .sf-dt-footer {
            flex-direction: column !important;
            align-items: stretch !important;
            padding: 12px !important;
        }

        .sf-dt-footer__meta {
            width: 100% !important;
            justify-content: space-between !important;
        }

        .sf-dt-footer .dataTables_info {
            padding-left: 0 !important;
        }

        .sf-dt-footer .dataTables_info::before {
            display: none !important;
        }

        .sf-dt-footer .dataTables_paginate,
        .sf-dt-footer .dataTables_paginate ul.pagination {
            width: 100% !important;
            margin-left: 0 !important;
            justify-content: center !important;
        }

        .sf-dt-footer .dataTables_paginate li.paginate_button a {
            min-width: 32px !important;
            height: 32px !important;
            padding: 0 8px !important;
        }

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

    /* Keep switch checkbox inside the toggle so focus does not scroll the table left */
    #sample_1_wrapper .m-switch,
    #sample_1_wrapper .m-switch > label {
        position: relative;
        display: inline-block;
        vertical-align: middle;
    }
    #sample_1_wrapper .m-switch input:empty {
        margin-left: 0 !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        height: 100% !important;
    }
    /* // @shiv-shankar - UI change stopping the status toggle line-height from stretching table rows */
    #sample_1_wrapper .m-switch input:empty ~ span {
        line-height: 20px !important;
        height: 20px !important;
        margin: 0 !important;
    }


    /* Action edit button green styling override */
    .table-action-circle.btn-green-outline {
        background-color: #EBF7EE !important;
        border: 1px solid #A3D9C9 !important;
        color: #519C66 !important;
    }
    .table-action-circle.btn-green-outline:hover {
        background-color: #D1EEDC !important;
        border-color: #388E3C !important;
        color: #2E7D32 !important;
    }

    /* Column min-widths for readability */
    #sample_1 th:nth-child(3),
    #sample_1 td:nth-child(3) {
        min-width: 180px !important;
    }
    #sample_1 th:nth-child(4),
    #sample_1 td:nth-child(4) {
        min-width: 160px !important;
    }
    #sample_1 th:nth-child(5),
    #sample_1 td:nth-child(5) {
        min-width: 150px !important;
    }
    #sample_1 th:nth-child(6),
    #sample_1 td:nth-child(6) {
        min-width: 200px !important;
    }
    #sample_1 th:nth-child(7),
    #sample_1 td:nth-child(7) {
        min-width: 200px !important;
    }
    .dataTables_wrapper{
		margin-top:0 !important;
	}

    /* Hide Enable OTP Login column from company list table */
    #sample_1 th.col-otp-login-hidden,
    #sample_1 td.col-otp-login-hidden,
    #sample_1_wrapper .dataTables_scrollHead th.col-otp-login-hidden {
        display: none !important;
    }
</style>
<div class="m-content">
	<div class="row">
        <div class="col-md-12">
            <!-- Tabs Row matching standard digital_twin_header pattern -->
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container">
                <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <div class="btn-div" style="width: auto; margin-right: 0;">
                            <a href="<?=site_url('admin/company/list');?>?filterStatus=0" class="<?= ($filterStatus == 0 || $filterStatus === null || $filterStatus === '') ? 'company-active-tab' : 'company-inactive-tab'; ?> ">
                                <img src="<?=site_url();?>assets/image_used/Group 1183.svg" alt="Active Company" class="m-menu__link-icon" style="width: 16px; height: 16px; margin-right: 8px;">
                                Active Company
                            </a>
                        </div>
                        <div class="btn-div" style="width: auto; margin-right: 0;">
                            <a href="<?=site_url('admin/company/list');?>?filterStatus=1" class="<?= $filterStatus == 1 ? 'company-active-tab' : 'company-inactive-tab'; ?> ">
                                <img src="<?=site_url();?>assets/image_used/Group 1183.svg" alt="In-Active Company" class="m-menu__link-icon" style="width: 16px; height: 16px; margin-right: 8px;">
                                In-Active Company
                            </a>
                        </div>
                    </div>
                    <div>
                        <a href="<?= site_url() ;?>admin/company/add-company" class="company-add-btn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1F4C7E" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: middle;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg> Add Company
                        </a>
                    </div>
                </div>
            </div>

            <!-- Table Portlet -->
            <div class="m-portlet m-portlet--mobile bg-white company-table-portlet" id="company-table-container" style="display: none;">
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="m-portlet__body">
					<!--begin: Datatable -->
					<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
						<thead class="">
							<tr> 
								<th>
									Id
								</th>
								<th title="Field #2">
									Creation Date
								</th>
								<th title="Field #2">
									Name
								</th>
								<th title="Field #3">
									Industry Name
								</th>
								<th>
									Admin Name
								</th>
								<th>
									Admin Email
								</th>
								<th>
									Company Base URL
								</th>
								<th class="text-center">Deleted Resources</th>
								<th class="text-center">Active Resources</th>
								<th class="text-center">
									Company logo
								</th>
								<th title="Field #4" class="text-center">
									Status
								</th>
								<th class="text-center">Enable Email</th>
                                <th class="text-center">Enable Insight</th>
								<th class="text-center">Enable Schedule</th>
								<th class="text-center col-otp-login-hidden">Enable OTP Login</th>
								<th class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
								if($company_list !=''){
									foreach ($company_list as $key => $value) {
										$company_admindata = $this->CompanyModel->getCompanyAdminDetail($value->company_id);
										$delete_resource = $this->SitefunctionIot->get_data_by_id("locations","company_id",$value->company_id,"*",array("compatibility_status"=>"1","deleted_at !="=>"0000-00-00 00:00:00 "),"","","","number");
										$active_resource = $this->SitefunctionIot->get_data_by_id("locations","company_id",$value->company_id,"*",array("compatibility_status"=>"1","deleted_at "=>"0000-00-00 00:00:00 "),"","","","number");
							?>
							<tr> 
								<td>
									<?=$value->company_id;?>
								</td>  
								<td>
									<?php // @shiv-shankar - UI change showing the company creation date as DD-MM-YYYY ?>
									<?= !empty($value->created_at) ? date('d-m-Y', strtotime($value->created_at)) : ''; ?>
								</td>
								<td>
									<?=$value->company_name;?>
								</td>
								<td>
									<?=$value->industry_name;?>
								</td>
								<td>
									<?=$company_admindata !='' ? $company_admindata->firstname." ".$company_admindata->lastname : "";?>
								</td>
								<td>
									<?=$company_admindata !='' ? $company_admindata->email : "";?>
								</td>
								<td>
                                    <!-- @shiv-shankar - UI change adding https:// to the company base url if it is not present in the url -->
                                <?= (strpos($value->company_base_url, 'http://') !== 0 && strpos($value->company_base_url, 'https://') !== 0 && !empty($value->company_base_url)) ? 'https://' . $value->company_base_url : $value->company_base_url; ?>
								</td>
								<td class="text-center">
									<div style="display: inline-flex; align-items: center; gap: 8px;">
                                        <!-- <span class="badge-count-red"><?=(!empty($delete_resource) ? $delete_resource : 0); ?></span> -->
										<?php if (!empty($delete_resource) && $delete_resource > 0): ?>
											<a href="<?=site_url();?>admin/company/resource/view?company_id=<?=$value->company_id;?>" class="resources-view-btn rs-active" title="Resources View">
												<?=(!empty($delete_resource) ? $delete_resource : 0); ?>
											</a>
                                        <?php else : ?>
                                            <span class="resources-view-btn resources-view-btn--disabled">0</span>
										<?php endif; ?>
										
									</div>
								</td>
								<td class="text-center">
									<div style="display: inline-flex; align-items: center; gap: 8px;">
										<?php if (!empty($active_resource) && $active_resource > 0): ?>
											<a href="<?=site_url();?>admin/company/resource/list?company_id=<?=$value->company_id;?>" class="resources-view-btn rs-active" title="Resources View">
                                                <?=(!empty($active_resource) ? $active_resource : 0); ?>
												<!-- <img src="<?=site_url();?>assets/image_used/checksheet-control.svg" alt="Resources View"> -->
											</a>
                                        <?php else : ?>
                                            <span class="resources-view-btn resources-view-btn--disabled">0</span>
										<?php endif; ?>
									</div>
								</td>
								<td class="text-center">
									<div style="display: flex; justify-content: center;">
										<?php
											$company_logo_url = IMAGES_UPLOAD_DISPLAY_PATH."company_logos/".$value->company_logo;
											if($value->company_logo && file_exists($company_logo_url)):
										?>
											<div class="company-logo-avatar">
												<img src="<?=site_url().$company_logo_url;?>" alt="Logo">
											</div>
										<?php else: ?>
											<!-- <div class="company-logo-avatar-placeholder">
												<i class="la la-building"></i>
											</div> -->
										<?php endif;?>
									</div>
								</td>
								<td class="text-center">
									<span class="m-switch m-switch--outline m-switch--warning">
										<label class="mb-0">
											<input type="checkbox" class="company_status_change" name="company_status" rel="<?=$value->company_id;?>" <?=$value->company_status == 0 ? 'checked="checked"' : '';?>>
											<span></span>
										</label>
									</span>
								</td>
								<td class="text-center">
									<span class="m-switch m-switch--outline m-switch--warning">
										<label class="mb-0">
											<input type="checkbox" class="company_notification_change" name="email_notification" rel="<?=$value->company_id;?>" <?=$value->email_notification == 1 ? 'checked="checked"' : '';?>>
											<span></span>
										</label>
									</span>
								</td>
                                <td class="text-center">
									<span class="m-switch m-switch--outline m-switch--warning">
										<label class="mb-0">
											<input type="checkbox" class="company_insight_change" name="company_insight" rel="<?=$value->company_id;?>" <?=$value->dashboard_insight_status == 1 ? 'checked="checked"' : '';?>>
											<span></span>
										</label>
									</span>
								</td>
								<td class="text-center">
									<span class="m-switch m-switch--outline m-switch--warning">
										<label class="mb-0">
											<input type="checkbox" class="is_schedule_fun" name="is_schedule_fun" rel="<?=$value->company_id;?>" <?=$value->is_schedule_fun == 1 ? 'checked="checked"' : '';?>>
											<span></span>
										</label>
									</span>
								</td>
								<td class="text-center col-otp-login-hidden">
									<span class="m-switch m-switch--outline m-switch--warning">
										<label class="mb-0">
											<input type="checkbox" class="is_mobile_otp_login" name="is_mobile_otp_login" rel="<?=$value->company_id;?>" <?=(!empty($value->is_mobile_otp_login) && (int) $value->is_mobile_otp_login === 1) ? 'checked="checked"' : '';?>>
											<span></span>
										</label>
									</span>
								</td>
								<td class="text-center">
									<!-- <div style="display: inline-flex; align-items: center; gap: 8px;">
										<a href="<?=site_url();?>admin/company/add-company?company_id=<?=$value->company_id;?>" class="table-action-circle btn-green-outline" title="Edit">
											<i class="la la-edit"></i>
										</a>
										<a href="javascript:void(0)" class="cronIcon table-action-circle" rel="<?=$value->company_id;?>" title="Offline Alert">
											<i class="la la-bell"></i>
										</a>
									</div> -->

                                    <div class="dropdown">
                                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                           <a class="dropdown-item" href="<?=site_url();?>admin/company/add-company?company_id=<?=$value->company_id;?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                           <a class="dropdown-item cronIcon" rel="<?=$value->company_id;?>">
                                                <img src="<?= site_url(); ?>assets/image_used/Table Action.svg?>" alt="Offline Alert"><span>Offline Alert</span>
                                           </a>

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
	$('#datepicker_todate').datepicker({ dateFormat: 'mm/dd/yyyy' });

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
                    //columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                    columns: [0, 1, 2, 3, 4],
                    format: {
                        body: function(data, row, column, node) {
                            if (column === 2 || column === 3) {
                                // For columns 2 and 3, format the data as text
                                return '="' + data + '"';  // Excel formula to force text
                            }
                            return data;
                        }
                    }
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
            $('#company-table-container').fadeIn(200);
            setTimeout(function(){
                var table = $('#sample_1').DataTable();
                table.columns.adjust();
            }, 100);
        }
	});

    // Preserve table scroll position when a switch is focused/clicked
    $('#sample_1_wrapper').on('mousedown', '.m-switch', function () {
        var $scroll = $(this).closest('.dataTables_scroll');
        var $body = $scroll.find('.dataTables_scrollBody');
        var $head = $scroll.find('.dataTables_scrollHead');
        var scrollLeft = $body.scrollLeft();
        requestAnimationFrame(function () {
            $body.scrollLeft(scrollLeft);
            $head.scrollLeft(scrollLeft);
        });
    });
	});

    // $('#sample_1').dataTable({
    //     order: [],
    //     dom: 'Bfrtip',
    //     buttons: [
    //         'excel'
    //     ],
    //     "drawCallback": function( settings ) {
    //         $(".company_status_change").bootstrapSwitch();
    //         $(".company_notification_change").bootstrapSwitch();
    //         $(".is_schedule_fun").bootstrapSwitch();
    //     },
    //     aoColumnDefs: [
    //         {
    //             bSortable: false,
    //             aTargets: [ -1 ]
    //         }
    //     ]
    // });
    $(document).on("click", ".cronIcon", function(e){
    	e.preventDefault();
    	var company_id = $(this).attr('rel');
    	if(company_id){
    		$.ajax({
                type:'get',
                url: site_url+'admin/company/CompanyController/get_cron_users',
                data: { company_id:company_id },
                success:function(response){
                    $(".ajax_data_div").html(response);
                    $('#ajax_data_modal').modal('toggle');
                }
            });
    	}
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<!-- @maulik@06092024 - make it searchable -->
<script type="text/javascript">
	$("#industry_id").select2({
		placeholder:"Select Industry"
    });

	// @maulik@17122024 - ## SwalConfirmationPopup
	$('#sample_1').on('change', '.company_status_change', function(event) {
		var $this = $(event.target); // The specific checkbox
		var state = event.target.checked;
		var company_id = $this.attr("rel");
		var status = state == true ? 0 : 1;

		Swal.fire({
			title: 'Are you sure?',
			html: "<b>Do you really want to change the company status?</b> <br><br>(Please note that, if a company is disabled, all associated users will be logged out from the application)",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				// User confirmed the change, proceed with the status update
				$.ajax({
					type: 'GET',
					url: site_url + "admin/company/changeStatus/",
					data: { company_status: status, company_id: company_id },
					success: function(data) {
						Swal.fire(
							'Updated!',
							'Company status has been updated.',
							'success'
						);
					},
					error: function(xhr, status, error) {
						// Revert the checkbox to its original state if the request fails
						$this.prop('checked', !state);
						Swal.fire(
							'Error!',
							'An error occurred while updating the company status.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.prop('checked', !state);
			}
		});
	});


    $('#sample_1').on('change', '.company_notification_change', function(event) {
		var $this = $(event.target);
		var state = event.target.checked;
	    var company_id = $this.attr("rel");
	    var status = state == true ? 1 : 0;

	    Swal.fire({
			title: 'Are you sure?',
			text: "Do you really want to change email notification status?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					type: 'GET',
					url: site_url+"admin/company/CompanyController/changeNotificationStatus",
					data:{notification_status:status,company_id:company_id},	
					success:function(data){
						Swal.fire(
							'Updated!',
							'Company notification status updated successfully',
							'success'
						);
					},
					error: function(xhr, status, error) {
						// Revert the checkbox to its original state if the request fails
						$this.prop('checked', !state);
						Swal.fire(
							'Error!',
							'An error occurred while updating the company status.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.prop('checked', !state);
			}
		});
	});

	$('#sample_1').on('change', '.is_schedule_fun', function(event) {
	    var $this = $(event.target);
		var state = event.target.checked;
	    var company_id = $this.attr("rel");
	    var status = state == true ? 1 : 0;
	    let status_name = status == true ? 'Active' : 'In-active';

		Swal.fire({
			title: 'Are you sure?',
			text: "Do you really want to change schedule status?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					type: 'GET',
					url: site_url + "admin/company/CompanyController/changeScheduleFunctionalityStatus",
					data: { schedule_fun_status: status, company_id: company_id },
					success: function(data) {
						Swal.fire(
							'Updated!',
							'Company schedule status updated successfully',
							'success'
						);
					},
					error: function(xhr, status, error) {
						// Revert the checkbox to its original state if the request fails
						$this.prop('checked', !state);
						Swal.fire(
							'Error!',
							'An error occurred while updating the company status.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.prop('checked', !state);
			}
		});
	});

	//@kiran@18082026#mobileOtpLogin - Enable/Disable mobile OTP login per company
	$('#sample_1').on('change', '.is_mobile_otp_login', function(event) {
	    var $this = $(event.target);
		var state = event.target.checked;
	    var company_id = $this.attr("rel");
	    var status = state == true ? 1 : 0;

		Swal.fire({
			title: 'Are you sure?',
			text: "Do you really want to change mobile OTP login status?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					type: 'GET',
					url: site_url + "admin/company/CompanyController/changeMobileOtpLoginStatus",
					data: { otp_login_status: status, company_id: company_id },
					success: function(data) {
						Swal.fire(
							'Updated!',
							'Company mobile OTP login status updated successfully',
							'success'
						);
					},
					error: function(xhr, status, error) {
						$this.prop('checked', !state);
						Swal.fire(
							'Error!',
							'An error occurred while updating the company status.',
							'error'
						);
					}
				});
			} else {
				$this.prop('checked', !state);
			}
		});
	});
	// end

    $('#sample_1').on('change', '.company_insight_change', function(event) {
		var $this = $(event.target);
		var state = event.target.checked;
	    var company_id = $this.attr("rel");
	    var status = state == true ? 1 : 0;

	    Swal.fire({
			title: 'Are you sure?',
			text: "Do you really want to change Insight status?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					type: 'GET',
					url: site_url+"admin/company/CompanyController/changeInsightStatus",
					data:{insight_status:status,company_id:company_id},	
					success:function(data){
						Swal.fire(
							'Updated!',
							'Company Insight status updated successfully',
							'success'
						);
					},
					error: function(xhr, status, error) {
						// Revert the checkbox to its original state if the request fails
						$this.prop('checked', !state);
						Swal.fire(
							'Error!',
							'An error occurred while updating the company Insight.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.prop('checked', !state);
			}
		});
	});
</script>