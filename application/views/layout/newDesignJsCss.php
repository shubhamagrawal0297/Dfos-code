<style type="text/css">

/** New design css added by Bhavesh **/
#sample_1 > thead, #sample_2 > thead{ background-color: transparent;}
.m-portlet .m-portlet__body {
    color: #6E7079;
}
.btn.btn-white {
        background-color: #fff;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 400;
        color: #6C7D91;
        padding: 9.5px 8px !important;
        text-transform: uppercase;
        width: 145px;
        height: 38px;
    }
    .btn-white img, .buttons-excel img{ width: 16px; height: 16px;}
    .dataTables_wrapper .dataTables_filter {
        float: left !important;
    }
    #sample_1_filter img, #sample_2_filter img { position: absolute; left: 0; margin-top: 12px; margin-left: 7px; width: 12px; height: 12px;}
    .dataTables_wrapper .dataTables_scroll { background-color: #fff; border-radius: 10px;}
    .dataTables_wrapper { margin-top: 20px;}
    .dataTables_wrapper .dataTables_filter { margin-bottom: 10px;}
    .dataTables_wrapper .dataTables_filter input { background-color: #fff !important; border-radius: 4px !important; padding: 9px 10px 10px 26px !important; min-width: calc(15vw); border: transparent !important; font-size: 14px; color: #6C7D91; height: 38px;}
    div.dt-buttons { position: relative; float: right !important; right: 301px;}
    table.dataTable thead th, table.dataTable thead td { border-bottom: 1px solid #E1E2E9 !important;background-color: #fff !important;}
    /* .table-bordered th, .table-bordered td { border: 1px solid #E1E2E9 !important;} */
    .table-bordered th, .table-bordered td { border-left: none !important; border-right: none !important;padding: 10px !important; }
    .dataTables_wrapper .dataTables_info { clear: none !important; padding-top: 0 !important;}
    button.dt-button.buttons-excel{ background-color: #fff !important; color: #6C7D91 !important; border-radius: 4px; padding: 7px 26px; font-size: 14px; font-weight: 400; width: 139px; height: 38px; text-align: center; margin-bottom: 0}
    .select2-container--default .select2-selection--multiple .select2-selection__rendered { padding: 7px 10px !important;}
    table.dataTable.stripe tbody tr.odd, table.dataTable.display tbody tr.odd { background-color: #fff !important;}
    .dataTables_length { margin-top: 12px;}
    .dataTables_length label { color: #A6A8B1;}
    .dataTables_length select { width: 58px; height: 23px !important; background-color: #5E636614 !important; margin-right: 10px; border-radius: 5px !important; display: inline-block; font-size: 12px; padding: 0 4px !important;}
    .dataTables_info { margin-top: 12px; margin-left: 16px; padding-top: 0; color: #666666 !important; font-size: 14px; line-height: 23px;}
    .dataTables_wrapper .dataTables_paginate { margin-top: 8px; padding-top: 0;}
    table.dataTable thead th, table.dataTable tfoot th { font-weight: 400 !important; color: #2C2D33; text-transform: capitalize; font-size: 14px;}
    #sample_1_filter label, #sample_2_filter label { margin-bottom: 0px !important;}
    .dropdown-menu.dropdown-menu-right { padding: 0 !important;}
    .dropdown-item img { margin-right: 8px; width: 17px; height: 17px;}
    .dropdown-menu .dropdown-item:last-child {
        border-bottom: none;
    }
    table.dataTable thead .sorting_asc { background-position-y: 14px;}
    #plantlisttable thead th, #plantlisttable td {
        border-top: none;
        border-bottom: none;
    }
    table.tbldynamic label {
        display: inline;
    }
    table.tbldynamic .m-switch {
        display: inline;
        margin-right: 25px;
    }
    .tbldynamic th {
        color: #2C2D33;
    }
    .tbldynamic td {
        color: #6E7079;
    }
    .copyBtn { border: .2px solid #E1E1E1;
    padding: 3px;
    background-color: #FAFBFF !important;
    border-radius: 3px;
    -webkit-border-radius: 3px;
    -moz-border-radius: 3px;
    -ms-border-radius: 3px;
    -o-border-radius: 3px; }
    .copyBtn img { width: 17px; height: 17px;}
    .resourceTbl th:nth-child(1), .resourceTbl td:nth-child(1) {border-left: 1px solid #E1E2E9 !important;}
    .resourceTbl th,.resourceTbl td{ /*border-left: 1px solid #E1E2E9 !important;*/ border-right: 1px solid #E1E2E9 !important; padding: 10px !important;} 
    .resourceTbl.no-footer{ border-bottom: 1px solid #E1E2E9 !important;}
    .resourceTbl select.form-control { height: 40px !important; border-radius: 3px; padding: 3px;}
    .resourceTbl .m-checkbox > span { border: 1px solid #CFD3D4; border-radius: 8px; height: 24px; width: 24px;}
    .resourceTbl label.m-checkbox { margin-top: 2px; margin-bottom: 3px !important; line-height: 24px; padding-left: 35px;}
    table.dataTable label{ margin-bottom: 0;}
    .resourceTbl .select2-container--default .select2-selection--single, .resourceTbl .select2-container--default .select2-selection--multiple { 
        border-radius: 3px;
        -webkit-border-radius: 3px;
        -moz-border-radius: 3px;
        -ms-border-radius: 3px;
        -o-border-radius: 3px;
    }
    .resourceTbl input.form-control { border-radius: 3px;
        -webkit-border-radius: 3px;
        -moz-border-radius: 3px;
        -ms-border-radius: 3px;
        -o-border-radius: 3px; }

    .file-upload-button { position: relative; }
	.file-upload-button input[type="file"] { position: absolute; left: 0; top: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; }
	.file-upload-button:after { content: attr(data-text); color: #6C7D91; background-color: #F8FAFC; padding: 8.52px 15.9px; border-radius: 4px; display: inline-block; }
    table.dataTable thead .sorting_asc {
        background-image: none !important;
    }
    tbody tr td {
        word-wrap: break-word;
    }
    /* .dataTables_scrollBody{ min-height: 100px;} */
    .dataTables_scrollBody table.table-bordered thead { visibility: collapse; }



/**** Custom CSS for forms and buttons ****/
    .m-form__actions .btn-success, .m-form__actions .btn-secondary{
        width: 110.88px;
        padding: 10.47px 9.86px;
        border-radius: 4px;
        -webkit-border-radius: 4px;
            -moz-border-radius: 4px;
            -ms-border-radius: 4px;
            -o-border-radius: 4px;
        font-size: 14px;
        float: right;
        border: none;
    }
    .m-form__actions .btn-secondary {
        margin-right: 12px;
        background-color: #F8FAFC;
        color: #6C7D91;
    }
    .m-form__actions .btn-success {
        background-color: #5570F1;
    }
    .remove_kpi {
        font-style: normal;
        font-size: 28px;
        font-family: "LineAwesome";
        height: 32px;
        width: 32px;
        background-color: #F8FAFC;
        text-align: center;
        padding: 5px;
        line-height: 15px;
        color: #6C7D91;
        border-radius: 4px;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        -ms-border-radius: 4px;
        -o-border-radius: 4px;
    }
    .btn-add img {
        width: 13px;
        height: 13px;
        color: #45464E;
        margin-top: -1px;
    }
    button.btn-add {
        font-size: 14px;
        background-color: #F8FAFC;
        width: 106px;
        height: 41px;
        padding: 10px;
        border-radius: 6px;
        -webkit-border-radius: 6px;
        -moz-border-radius: 6px;
        -ms-border-radius: 6px;
        -o-border-radius: 6px;
        color: #45464E;
    }
    .hidden {
        visibility: hidden;
    }
    .btn-tblExport { font-size: 12px;
        background-color: #F8FAFC;
        width: 106px;
        height: 23px;
        padding: 1.5px 13px 3px;
        border-radius: 4px;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        -ms-border-radius: 4px;
        -o-border-radius: 4px;
        color: #6C7D91;}
    .btn-tblExport img { width: 12px; height: 12px;}
    .btn-tblExportRef img { width: 12px; height: 12px;}
    .btn-tblExportRef { font-size: 12px;
        background-color: #F8FAFC;
        width: 176px;
        height: 23px;
        padding: 1.5px 13px 3px;
        border-radius: 4px;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        -ms-border-radius: 4px;
        -o-border-radius: 4px;
        color: #6C7D91;
        margin-left: 10px;
    }
    .mt-6 { margin-top: 6px;}
    .mt-20 { margin-top: 20px;}
    .rounded-12 {
        -webkit-border-radius: 12px;
        -moz-border-radius: 12px;
        -ms-border-radius: 12px;
        -o-border-radius: 12px;
        border-radius: 12px; }
    .m-portlet .m-portlet__body .m-portlet__body {
            padding: 20px 20px 6px !important;
    }
    .m-portlet .m-portlet__body .m-portlet__foot {
        border-top: 1px solid #E1E2E9;
        padding: 24px;
    }
    .m-portlet { background-color: transparent; box-shadow: none;}
    .m-portlet .m-portlet__body { padding: 0;}
    .downloadBtn { background-color: #F8FAFC !important; color: #6C7D91; padding: 10px;}
    .btn-secondary img { width: 17px; height: 17px; margin-right: 8px;}
    .m-checkbox-inline .m-checkbox > span, .m-checkbox-list .m-checkbox > span {
        border: 1px solid #CFD3D4;
        border-radius: 8px;
        -webkit-border-radius: 8px;
        -moz-border-radius: 8px;
        -ms-border-radius: 8px;
        -o-border-radius: 8px;
        height: 24px;
        width: 24px;
    }
    .m-checkbox-inline label.m-checkbox {
        padding-left: 35px;
        line-height: 24px;
    }
    .btn-calculate {position: absolute; right: 38px; margin-top:16px; background-color: #F8FAFC !important; }
    .rounded-5 {
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        -ms-border-radius: 5px;
        -o-border-radius: 5px;
        border-radius: 5px; }
    /* Style when input has text (not showing placeholder) */
    input.m-input:not(:placeholder-shown) {
        background-color: #F8FAFC;
        color: #6E7079;
    }
    input.m-input:placeholder-shown {
        color: #AEAEAE;
    }
    .active-color {
        color: #519C66;
        background-color: #32936F29 !important;
    }
    .stopped-color {
        background-color: #FDEAE9 !important;
        color: #E72B2B;
    }
    .expired-color {
        background-color: #F1F1F1 !important;
        color: #8D8E8E;
    }
    .planned-color {
        background-color: #FFF2E2 !important;
        color: #1C1D22;
    }
    .send-acceptence-color{
        background-color: #4b7394 !important;
        color: #ffffff;
    }
    .master-color {
        background-color: #96284d !important;
        color: #ffffff;
    }
    .Hidden-color {
        background-color: #767676 !important;
        color: #ffffff;
    }
    .npd-master-color {
        background-color: #1e5c8f !important;
        color: #ffffff;
    }
    .npd-draft-color {
        background-color: #595d53 !important;
        color: #ffffff;
    }
    .NPD-QAV-color {
        background-color: #633aad !important;
        color: #ffffff;
    }
    .cloned-color {
        background-color: rgb(240, 11, 68) !important;
        color: #ffffff;
    }
    .uat-color {
        background-color: #F59E0B !important;
        color: #ffffff !important;
    }
    /* //@mitesh@16032026#PQCSLinkage */
    .linked-color {
        background-color: #1e5c8f !important;
        color: #ffffff;
    }
    .hold-color {
        background-color: #FFF4E5 !important;
        color: #D97706;
    }
    .btn-status {
        text-align: center;
        border-radius: 8px;
        padding: 4px 14px;
        font-size: 12px;
        width: 82px;
    }
    .viewDetailBtn {
        padding: 4px 7px;
        width: 90px;
        color: #5570F1;
        background-color: #E4E8FD;
    }
    #sample_1 > thead, #sample_2 > thead{ background-color: #fff !important;}









    /***** New Design CSS from bundle style css file *****/
    label {
        margin-bottom: 8px; }
    .table-striped tbody tr:nth-of-type(odd) {
        /* background-color: #f4f5f8; */ }
    .modal .modal-content .modal-header {
        padding: 24px 24px 20px 24px; }
    .modal .modal-content .modal-body {
        padding: 0px; }
    .modal .modal-content .modal-footer {
        padding: 24px; }
    .m-portlet__body {
        padding: 24px 24px 11px 24px;
    }
    .m-portlet__foot {
        border-top: 1px solid #E1E2E9;
        padding: 24px;
    }
    body{ font-size: 14px; }
    .m-radio > span:after {
        border: solid #5570F1;
        background: #5570F1; }
    .m-radio > input:checked ~ span {
        border: 1px solid #5570F1; }
    .m-form .m-form__actions {
        padding: 0; }
    .row {
        border-radius: 5px; }
    .form-control { padding: 10px; border: 1px solid #E1E2E9;
        border-radius: 7px;}
    select.form-control:not([size]):not([multiple]) {
        height: calc(2.55rem + 8px); }
    .dropdown-item { border-bottom: 1px solid #E1E2E9;  }
    .modal-open .modal { background-color: #F4F5FA25; }
    .modal-header .close {
        padding: 14px 7px 8px;
        margin: -6px 0px 0px auto;
        border-radius: 8px;
        background-color: #F8FAFC; }
    
    @media (min-width: 576px) {
        .modal.show .modal-dialog {
            margin: 1.75rem auto !important;
        }
        .modal.show .modal-dialog:not(.modal-dialog-scrollable) {
            min-height: calc(100% - 3.5rem);
            display: flex;
            align-items: center;
        }
        .modal.show .modal-dialog:not(.modal-dialog-scrollable) .modal-content {
            width: 100%;
        }
    }
    @media (max-width: 575.98px) {
        .modal.show .modal-dialog {
            margin: 0.75rem auto !important;
        }
    }
    .dropdown-menu {
        border-radius: 5px; }
    .dropdown-menu > .dropdown-item {
        padding: 12px; font-size: 14px; }
    .modal .modal-content {
        border-radius: 12px; }
    .modal .modal-content .modal-header .modal-title {
      font-weight: 600;
      font-size: 18px; }
    .modal .modal-content .modal-header .close:before {
        font-size: 18px; }
    .modal .modal-content .modal-header .modal-title {
        color: #45464E; }
    label.form-label {
        color: #45464E;
    }
    .m-switch input:empty ~ span {
        height: 20px;
        width: 40px;
        -webkit-border-radius: 20px;
        -moz-border-radius: 20px;
        -ms-border-radius: 20px;
        -o-border-radius: 20px;
        border-radius: 20px; }
    .m-switch input:empty ~ span:before,
    .m-switch input:empty ~ span:after {
        width: 40px;
        -webkit-border-radius: 20px;
        -moz-border-radius: 20px;
        -ms-border-radius: 20px;
        -o-border-radius: 20px;
        border-radius: 20px; }
    .m-switch input:empty ~ span:after {
        height: 16px;
        width: 16px;
        top: 2px;
        bottom: 2px;}
    .m-switch input:checked ~ span:after {
        margin-left: 20px; }
    .m-switch input:empty ~ span:after {
        background-color: rgba(187, 197, 203, 1); }
    
    .m-switch.m-switch--outline.m-switch--warning input:empty ~ span:before {
        background-color: rgba(85, 112, 241, 0.12); }
    .m-switch.m-switch--outline.m-switch--warning input:checked ~ span:before {
        background-color: rgba(85, 112, 241, 0.4) }
    .m-switch.m-switch--outline.m-switch--warning input:checked ~ span:after {
        background-color: rgba(85, 112, 241, 1);}
    .m-form .m-form__actions {
        padding: 0; }
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        -webkit-border-radius: 7px;
        -moz-border-radius: 7px;
        -ms-border-radius: 7px;
        -o-border-radius: 7px;
        border-radius: 7px; }
    .select2-container--default .select2-selection--multiple,
    .select2-container--default .select2-selection--single {
        border: 1px solid #E1E2E9; }
    .m-body .m-content {
        padding: 20px 20px; }
    .m-checkbox.m-checkbox--brand > input:checked ~ span {
        border: 1px solid #716aca;  background-color: #5570F1;}
    .m-checkbox.m-checkbox--brand > span:after {
      border: solid #fff; }
    .btn.m-btn--hover-accent:hover, .btn.m-btn--hover-accent.active, .btn.m-btn--hover-accent:active, .btn.m-btn--hover-accent:focus,
    .show > .btn.m-btn--hover-accent.dropdown-toggle {
        border-color: transparent !important;
        color: #ffffff !important;
        background-color: transparent !important; } 
    .datepicker table tr td.disabled{
		background-color: #F8FAFC !important;
	}



    /* Added for datepicker and timepicker by @bhavesh-18062025 */
    /* Add to your stylesheet - temporary debug rule */
    .bootstrap-timepicker-widget, 
    .datepicker-dropdown {
        /* .daterangepicker */
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        /* background: red !important; Make it obvious */
    }
    .select2-dropdown{
            z-index: 1050 !important;
        }

    /* @Nilesh@27062025#form datatable design changes. */
    form#registerForm .dataTables_wrapper {
        margin-top: 0px;
    }
    /* end */

    .m-accordion__item-head {
        background: #F8FAFC !important;
        color: #45464E !important;
        padding: 12px 20px !important;
        font-size: 16px !important;
    }
    .m-accordion__item-title { padding-left: 0 !important;}
    .dropdown-menu.show { display: block !important; }
    .m-accordion.m-accordion--bordered .m-accordion__item, 
    .m-accordion.m-accordion--default .m-accordion__item {
        border: 1px solid #E1E2E9 !important;
    }

    .browser-window {
            border-radius: 8px;
            overflow: hidden;
        }
        .tab-content {
            display: none;
            padding: 20px;
            /* border-top: 1px solid #ccc; */
        }

        .tab-content.active {
            display: block;
        }
        .tab-container {
            margin-top:12px;
            display: flex;
            background: #F8FAFC;
            padding: 1px !important;
            border-radius: 0 !important;
            border: 0px !important;
        }

        .tab-bar {
            display: flex;
            /* flex-grow: 1;
            overflow: hidden; */
        }

        .tab {
            position: relative;
            padding: 8px 12px 8px 12px;
            background: #fff;
            border-radius: 6px 6px 0 0;
            margin-right: 2px;
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            /* max-width: 200px; */
            /* min-width: 40px; */
            flex-shrink: 1;
            height: 36px;
            transition: width 0.3s ease;
        }

        .tab.active {
            background: white;
            border-bottom: 1px solid white;
        }

        .tab-title {
            display: inline-block;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
            color: #6C7D91;
        }

        .tab.active .tab-title {
            color: #1F1F1F;
        }

        .tab-close {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            text-align: center;
            line-height: 16px;
            border-radius: 50%;
        }

        .tab-close:hover {
            background-color: #c1c1c1;
        }

        .new-tab-btn {
            padding: 0 12px;
            background: #e0e0e0;
            border: none;
            border-radius: 6px 6px 0 0;
            cursor: pointer;
            font-size: 18px;
        }

        .new-tab-btn:hover {
            background: #d0d0d0;
        }
        .tab-title img {margin-right: 5px; vertical-align: middle; }
        .activeTabImg {
           display: none;
        }
        .tab .inactiveTabImg {
            display: inline-block;
        }
        .tab.active .inactiveTabImg {
            display: none;
        }

        .tab.active .activeTabImg {
            display: inline-block;
        }
        .btn-active {
            height: 21px;
            text-align: center;
            line-height: 10px;
            margin-top: 60px;
            margin-right: -30px;
            background-color: #32936F29;
            font-size: 12px;
            color: #519C66;
            border: none;
            border-radius: 8px;
            width: 68px;
        }
        .btn-inactive {
            height: 21px;
            text-align: center;
            line-height: 10px;
            margin-top: 60px;
            /* margin-right: -30px; */
            background-color: #FDEAE9;
            font-size: 12px;
            color: #E72B2B;
            border: none;
            border-radius: 8px;
            width: 68px;
        }

        .homeTitle { position: absolute; margin-top: 1.5%; font-size: 20px; color: #fff; font-weight: bold; margin-left: 23px; }
        .btn-active:hover {
            background-color: #32936F29 !important;
            color: #519C66 !important;
        }
        .btn-inactive:hover {
            background-color: #FDEAE9 !important;
            color: #E72B2B !important;
        }
        .tab:hover {
            background-color: #F8FAFC;
        }
    .m-accordion__item-title img {
        margin-right: 12px;
    }
    .order-history-div {
        color: white;
        background-color: #111c31;
        padding-left: 8px;
        padding-top: 9px;
        padding-bottom: 3px;
        margin-bottom: 5px;
    }

    .renew_now_btn {
        padding: 8px;
        background-color: #00A963;
        font-size: 12px;
        border-radius: 20px;
        text-decoration: none;
    }

    .add_payment_plus_icon {
        padding: 8px;
        background-color: #1c2d4d;
        font-size: 12px;
        /* border-radius: 20px; */
        text-decoration: none;
    }

    .btn-add-payment {
        display: inline-block;
        background-color: #E4E8FD;
        color: #5670F1;
        font-weight: 500;
        font-size: 12px;
        padding: 4px 6.5px;
        border-radius: 5px;
        text-decoration: none;
        transition: 0.3s;
        /* border: 1px solid #E0E7FF; */
        white-space: nowrap;
    }

    .btn-add-payment:hover {
        background-color: #e0e7ff;
    }

    .btn-renew-now {
        display: inline-block;
        background-color: #32936F29;
        color: #519C66;
        font-weight: 500;
        font-size: 12px;
        padding: 4px 11px;
        border-radius: 8px;
        text-decoration: none;
        transition: 0.3s;
        /* border: 1px solid #BBF7D0; */
        white-space: nowrap;
    }

    .btn-renew-now:hover {
        background-color: #bbf7d0;
    }

        .tab-bar-wrapper {
            flex-grow: 1;
            overflow: hidden;
            margin: 0 10px;
        }

        .tab-bar {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none; /* Hide scrollbar for Firefox */
        }
        
        .tab-bar::-webkit-scrollbar {
            display: none; /* Hide scrollbar for Chrome/Safari */
        }

        .scroll-btn {
            width: 29px;
            height: 29px;
            padding: 5px;
            border-radius: 50px;
            background-color: #fff;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .scroll-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .scroll-btn img {
            width: 17px;
            height: 17px;
            max-width: 17px;
        }

    .btn-twins {
        width: 100%;
        /* box-shadow: 1px 1px 5px 1px grey !important; */
        border-radius: 4px;
    }

    .btn-div {
        /* width: 15%; */
        width: 100%;
        /* Standard fallback */
        width: -webkit-fill-available;
        /* Chrome, Safari */
        width: -moz-available;
        /* Firefox */
        width: stretch;
        /* Older Safari */
        margin-right: 10px;
    }

    .btn-div:last-child {
        margin-right: 0;
    }

    .btn-twin-header {
        display: flex;
    }

    .btn.btn-default {
        background: #F8FAFC !important;
        border-color: transparent !important;
    }

    .btn-success {
        background-color: #5670F1 !important;
        border-color: transparent !important;
    }

    .btn-div a {
        font-size: 14px;
        font-weight: 400;
    }

    .btn-div a.btn-default {
        color: #6C7D91;
    }

    .btn-div img.m-menu__link-icon {
        margin-right: 5px;
    }
    .disable-section-buttons-1 {
        background-color: #E4E8FD;
        color: #5670F1;
    }

    .uploadImageButton { position: absolute; margin-left: 18px; z-index:1; padding: 0; background-color: #E9ECF8; width: 200px; height: 40px; color: #6C7D91; text-transform: none; border-radius: 4px; font-size: 14px; font-weight: 400; border: 1px solid #E1E2E9; }
    .uploadImageButton img { width: 16px; height: 16px; }
    .previewBtn { visibility: visible; display: inline-block; float: left; margin-left: 18px; width: 140px; height: 40px; margin-top: 10px !important; border-radius: 4px; background-color: #E9ECF8; color: #6C7D91; font-weight: 400; font-size: 14px; padding: 7px 8.5px; border: 1px solid #E1E2E9; }
    .previewBtn img { width: 24px; height: 24px; margin-right: 8px;}
    .delete-section-image { display: inline-block; float: left; margin-left: 15px; margin-top: 10px; background-color: #FDE4E4; padding: 0; padding-top: 8px; text-align: center; width: 40px; height: 38px; border-radius: 4px;}

    .section-list-container .section-name, .section-list-container .questions-name { background-color: #F8FAFC; border: 1px solid #E1E2E9; padding: 12px 20px; border-radius: 5px; margin-bottom: 15px; cursor: pointer;}
    .section-list-container .section-name li strong, .section-list-container .questions-name li strong { margin-left: 12px; color: #45464E; }
    .section-list-container .section-name li strong, .section-list-container .questions-name .question strong { margin-left: 12px; color: #45464E; }
    .section-list-container .section-name li, .section-list-container .questions-name li { list-style: none;}
    .section-list-container .section-name li, .section-list-container .questions-name .question { list-style: none;}
    img.dragIcon {
        float: right;
        margin-top: 7px;
    }
    .back-btn, .change-previewbtn, .addQuestion { background-color: #F8FAFC !important; margin-top: 0px !important; border: none; color: #45464E; height: 38px; line-height: 22px;}
    .m-portlet__head-text { word-break: break-all; width: 90%; }
    .controls_btn .btn { padding: 16px 0px 0px; }
    .controls_btn a { color: black !important; }
    .controls_btn h5, .controls_btn a h5 { font-size: 13px; margin-top: 5px; margin-bottom: 0px; }

    @media screen and (max-width: 640px) {
        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter {
            float: left !important;
            text-align: center;
        }
        .bannerImg {
            object-fit: cover;
            height: calc(6vh);
        }
        .homeTitle {
            line-height: calc(6vh);
            margin-top: 0%;
            margin-left: 15px;
            font-size: calc(2.4vh);
        }
        .moduleSelectDiv {
            max-width: 90%;
            width: 90%;
            position: absolute;
            visibility: visible;
            margin-top: 88px;
            margin-left: 3px;
        }
        .hrLine {
            margin-top: 70px;
        }
    }

    .form-name {
        display: inline-block;
        max-width: 70%;      /* adjust as needed */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: middle;
    }
    .full-name {
        display: inline-block;
        width: 95%;      /* adjust as needed */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: middle;
    }
    /* @media (max-width: 767px) {
        .last-submit-date {
            margin-left: 0px !important;
        }
    } */
    
    @media (max-width: 767px) {
        .question {
            flex-wrap: wrap;
            align-items: flex-start;
        }

        .form-name,
        .full-name {
            width: 80%;
            max-width: 100%;
        }

        .last-submit-date {
            display: block;
            margin-left: 0px !important;
            margin-top: 6px;
            font-size: 12px;
        }

        .question span[style*="float:right"] {
            float: none !important;
            width: 100%;
            padding-top: 0.3rem !important;
        }
}


</style>

<script>
    //@bhavesh@18062025 - Dropdown Manager with Full Interaction Support
	// Dropdown Manager with Full Interaction Support
	// Robust Dropdown Manager with Error Handling
	var DropdownManager = {
		init: function() {
			try {
				this.cleanupEventHandlers();
				this.setupDropdowns();
				this.setupModalIntegration();
				this.setupItemHandlers();
				this.setupDocumentClickHandler();
				//this.setupPickerWidgets(); // New method for pickers
				//console.log('DropdownManager initialized successfully');
			} catch (error) {
				console.error('Initialization error:', error);
			}
		},

		cleanupEventHandlers: function() {
			// Safely remove existing handlers
			if ($('.dropdown-toggle').length) {
				$('.dropdown-toggle').off('.dropdown');
			}
			$(document).off('.dropdownGlobal');
			$(document).off('click.dropdownOutsideClick'); // Clean up our new handler
		},

		setupDropdowns: function() {
			// Verify dropdown elements exist
			if ($('.dropdown').length === 0) {
				//console.warn('No dropdown elements found');
				return;
			}

			$('.dropdown').each(function() {
				var $dropdown = $(this);
				var $toggle = $dropdown.find('[data-toggle="dropdown"]');
				var $menu = $dropdown.find('.dropdown-menu');

				// Verify elements exist before manipulation
				if ($toggle.length && $menu.length) {
					// Move menu to body if not already there
					if (!$menu.parent().is('body')) {
						$menu.detach().appendTo('body').data('parent', $dropdown);
					}

					// Safe toggle handler
					$toggle.off('click.dropdown').on('click.dropdown', function(e) {
						e.preventDefault();
						//console.log('Dropdown toggle clicked');

						// Close other dropdowns
						$('.dropdown-menu').not($menu).hide();

						// Toggle with existence check
						if ($menu.length) {
							$menu.toggle();
							if ($menu.is(':visible')) {
								DropdownManager.positionMenu($toggle, $menu);
							}
						}
					});
				} else {
					//console.warn('Dropdown elements missing in:', $dropdown);
				}
			});
		},

		// Add this new method for picker widgets
		/*setupPickerWidgets: function() {
			// Timepicker with proper body attachment
			$('#end_time').timepicker({
				defaultTime: '00:00:00',
				minuteStep: 1,
				secondStep: 1,
				showSeconds: true,
				showMeridian: false,
				modalBackdrop: false,
				appendTo: 'body' // Explicitly append to body
			}).on('show.timepicker', function(e) {
				console.log('Timepicker DOM element exists:', $('.bootstrap-timepicker-widget').length > 0);
				// var widget = $('.bootstrap-timepicker-widget');
				// widget.css({
				// 	'z-index': '99999',
				// 	'display': 'block',
				// 	'position': 'fixed' // Changed from absolute to fixed
				// });

				// $('.bootstrap-timepicker-widget')
				// 	.css({
				// 		'display': 'block !important',
				// 		'opacity': '1 !important',
				// 		'visibility': 'visible !important'
				// 	})
				// 	.show();
				
				// console.log('Current display value:', 
				// 	$('.bootstrap-timepicker-widget').css('display'));

				// Bring to front when shown
            	$('.bootstrap-timepicker-widget').css('z-index', '99999');

			});

			// Datepicker with explicit container
			$('.datepicker').datepicker({
				format: 'yyyy-mm-dd',
				autoclose: true,
				todayHighlight: true,
				container: 'body' // Explicit container
			}).on('show', function(e) {
				// Bring to front when shown
            	//$('.datepicker-dropdown').css('z-index', '99999');

				$('.datepicker-dropdown').css({
					'z-index': '99999',
					'position': 'fixed'
				});
			});

			// Prevent picker clicks from triggering dropdown close
			$(document).on('click', '.bootstrap-timepicker-widget, .datepicker-dropdown', function(e) {
				e.stopPropagation();
				e.stopImmediatePropagation(); // Add this
			});
		},*/

		// NEW METHOD: Handle clicks outside dropdowns
		setupDocumentClickHandler: function() {
			$(document).off('click.dropdownOutsideClick').on('click.dropdownOutsideClick', function(e) {
				// Check if click is outside any dropdown toggle or menu
				if (!$(e.target).closest('.dropdown, .dropdown-menu').length) {
					$('.dropdown-menu').hide();
				}
			});
		},

		positionMenu: function($toggle, $menu) {
			try {
				// Verify elements exist
				if (!$toggle.length || !$menu.length) {
					console.warn('Cannot position - elements missing');
					return;
				}

				var toggleRect = $toggle[0].getBoundingClientRect();
				var menuHeight = $menu.outerHeight();
				var spaceBelow = window.innerHeight - toggleRect.bottom;
				var spaceAbove = toggleRect.top;
				var scrollY = window.scrollY || document.documentElement.scrollTop;
				var windowHeight = window.innerHeight;
				
				// var topPosition = (spaceBelow > menuHeight) 
				// 	? toggleRect.bottom + window.scrollY 
				// 	: toggleRect.top + window.scrollY - menuHeight;

				// Determine best position (prioritize below if possible)
				let topPosition;
				if (spaceBelow > menuHeight || spaceBelow > spaceAbove) {
					// Position below toggle (preferred)
					topPosition = toggleRect.bottom + scrollY;
				} else {
					// Position above toggle (fallback)
					topPosition = toggleRect.top + scrollY - menuHeight;
					
					// If still not enough space above, adjust to fit
					if (topPosition < scrollY) {
						// Show what fits at the top
						menuHeight = Math.min(menuHeight, spaceAbove);
						topPosition = scrollY;
						$menu.css('max-height', spaceAbove + 'px');
						$menu.css('overflow-y', 'auto');
					}
				}
				
				// Safely set styles
				$menu.css({
					'position': 'absolute',
					'top': topPosition + 'px',
					'left': (toggleRect.left + window.scrollX - 120) + 'px',
					'z-index': 1070,
					'max-height': windowHeight * 0.8 + 'px' // Never exceed 80% of viewport
				});
				// Add scroll if needed (after measuring final height)
				if ($menu[0].scrollHeight > $menu.innerHeight()) {
					$menu.css('overflow-y', 'auto');
				}
			} catch (error) {
				console.error('Positioning error:', error);
			}
		},

		setupModalIntegration: function() {
			// Safe modal handlers
			$(document).on('show.bs.modal.dropdownGlobal', '.modal', function() {
				$('.dropdown-menu').hide();
				// Hide any visible pickers when modal opens
            	//$('.bootstrap-timepicker-widget, .datepicker-dropdown').hide();
			});

			$(document).on('hidden.bs.modal.dropdownGlobal', '.modal', function() {
				setTimeout(function() {
					DropdownManager.init();
				}, 100);
			});
		},

		setupItemHandlers: function() {
			// Safe item handler with existence check
			$(document).on('click.dropdownGlobal', '.dropdown-menu a', function(e) {
				var $item = $(this);
				var $menu = $item.closest('.dropdown-menu');
				
				// Handle regular links
				if ($item.attr('href') && $item.attr('href') !== '#') {
					return true; // Allow default navigation
				}
				
				// Handle modal triggers
				if ($item.data('toggle') === 'modal') {
					e.preventDefault();
					var target = $item.attr('data-target');
					if (target && $(target).length) {
						$menu.hide();
						$(target).modal('show');
					}
					return false;
				}
				
				// Default handling
				e.preventDefault();
				if ($menu.length) {
					$menu.hide();
				}
				
				// Add your custom click handling here
			});
		}
	};

	// Safe initialization
	$(document).ready(function() {
		// Verify jQuery is loaded
		if (typeof jQuery === 'undefined') {
			//console.error('jQuery is not loaded');
			return;
		}
		
		DropdownManager.init();
		
		// Safe AJAX complete handler
		$(document).ajaxComplete(function() {
			setTimeout(function() {
				DropdownManager.init();
			}, 100);
		});
	});

	// Safe DataTables integration
	if ($.fn.DataTable && $('#sample_1').length) {
		$('#sample_1').on('draw.dt', function() {
			setTimeout(function() {
				DropdownManager.init();
			}, 100);
		});
	}
	// Close dropdowns when clicking outside

    $('.modal').on('shown.bs.modal', function() {
        var $selects = $(this).find('select');
        $selects.each(function() {
            var $select = $(this);
            if ($select.hasClass('select2-hidden-accessible')) {
                return;
            }
            var id = $select.attr('id');
            var placeholderText = $select.attr('placeholder') || 
                                    $select.attr('data-placeholder') || 
                                    $select.data('placeholder') || 
                                    'Select option';
                         //$select.attr('data-placeholder') || 'Select option';
            
            // @mitesh@28082025#DigitalTwinDepartmentDesignationDropdown -- Addded if else conditions
            if(id=="digital_twin_department")
            {
                $select.select2({
                    tags: true,
                    placeholder: "Select Department",
                    dropdownParent: $select.closest('.modal-content'),
                });
            }
            else if(id=="digital_twin_designation")
            {
                $select.select2({
                    tags: true,
                    placeholder: "Select Designation",
                    dropdownParent: $select.closest('.modal-content'),
                });
            }
            else
            {
                if ($select.is('[data-sf-manual-select2]')) {
                    return;
                }
                $select.select2({
                    placeholder: placeholderText,
                    dropdownParent: $select.closest('.modal-content'),
                    //dropdownAutoWidth: true,
                    //allowClear: true
                });
            }
        });
    });
	//@bhavesh@18062025 - End Dropdown Manager with Full Interaction Support


    //@udit@13082025 - Start - Hide dropdowns on scroll
    window.addEventListener('scroll', function () {
    document.querySelectorAll('.dropdown-menu').forEach(function (menu) {
        if (menu.classList.contains('machine-row-menu')) {
            return;
        }
        if (window.getComputedStyle(menu).display === 'block') {
            menu.style.display = 'none';
        }
    });
     //@udit@13082025 - End - Hide dropdowns on scroll
});

</script>