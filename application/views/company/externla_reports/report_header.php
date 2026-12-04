<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<!-- <style type="text/css">
    .btn-twins{
        width: 100%;
        /* box-shadow: 1px 1px 5px 1px grey !important; */
        border-radius: 4px;
    }
    .btn-div{
        /* width: 15%; */
        width: 100%; /* Standard fallback */
        width: -webkit-fill-available; /* Chrome, Safari */
        width: -moz-available; /* Firefox */
        width: stretch; /* Older Safari */
        margin-right: 10px;
    }
    .btn-div:last-child {
        margin-right: 0;
    }
    .btn-twin-header{
        display: flex;
    }
    .btn.btn-default{
        background: #F8FAFC !important;
        border-color: transparent !important;
    }
    .btn-success{
        background-color: #5670F1 !important;
        border-color: transparent !important;
    }
    .btn-div a { font-size: 14px; font-weight: 400; } 
    .btn-div a.btn-default { color: #6C7D91;}
    .btn-div img.m-menu__link-icon { margin-right: 5px; }
    .btn-twin-header{
        overflow-x: auto;
    }
    @media only screen and (max-width: 600px) {
      .btn-twin-header {
        display: block;
      }
      .btn-div{
        width: 100%;
        margin-bottom: 10px;
      }
    }
</style> -->

<!-- @shiv.shankar - 23/11/26 - Updated the view of the report header for responsiveness -->
<style>
    .btn-twin-header {
        display: grid !important;
        grid-template-columns: 1fr; /* Small screens: 1 in a row */
        gap: 10px;
        width: 100%;
        overflow: visible !important;
    }
    .btn-div {
        width: 100%;
        margin: 0;
    }
    .btn-twins {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        white-space: normal;
        padding: 10px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.3;
    }
    .btn-twin-header .btn.btn-default {
        background: #F8FAFC !important;
        border-color: transparent !important;
        color: #6C7D91;
    }
    .btn-twin-header .btn.btn-success {
        background-color: #5670F1 !important;
        border-color: transparent !important;
        color: #ffffff !important;
    }
    .btn-div img.m-menu__link-icon {
        margin-right: 5px;
    }
    @media only screen and (max-width: 480px) {
        .btn-twin-header {
            grid-template-columns: 1fr;
        }
    }

    /* Medium screens (tablets / large phones): 2 in a row */
    @media (min-width: 576px) {
        .btn-twin-header {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Desktop / larger screens: all 5 in a single row */
    @media (min-width: 992px) {
        .btn-twin-header {
            grid-template-columns: repeat(5, 1fr);
        }
    }

    .btn-twin-header .btn-div {
        width: 100%;
        min-width: 0;
        margin: 0 !important;
    }

    .btn-twin-header .btn-twins {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        white-space: normal;
        word-break: break-word;
        padding: 10px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.3;
    }

    .btn-twin-header .btn.btn-default {
        background: #F8FAFC !important;
        border-color: transparent !important;
        color: #6C7D91;
    }

    .btn-twin-header .btn.btn-success {
        background-color: #5670F1 !important;
        border-color: transparent !important;
        color: #ffffff !important;
    }

    .btn-twin-header .btn-div img.m-menu__link-icon {
        margin-right: 5px;
    }
</style>
<div class="row mb-0 p-3 p-md-4 bg-white ml-0 mr-0">
    <div class="col-md-12 pl-0 pr-0">
        <div class="btn-twin-header">
            <div class="btn-div">
                <a href="<?=site_url();?>admin/module/url" class="btn btn-twins <?=$active_report == 'dashboard' ? 'btn-success' : 'btn-default';?>">
                    External Dashboard
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/module/formviaform/ttm-dynamic-button?button_url_type=1" class="btn btn-twins <?=$active_report == 'button' ? 'btn-success' : 'btn-default';?>">
                    Button URL
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/module/formviaform/ttm-dynamic-button?button_url_type=2" class="btn btn-twins <?=$active_report == 'bot' ? 'btn-success' : 'btn-default';?>">
                    BOT URL
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/module/formviaform/qrlabel-redirection" class="btn btn-twins <?=$active_report == 'qr-label' ? 'btn-success' : 'btn-default';?>">
                    Qr Label Redirection
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/external/report/add" class="btn btn-twins <?=$active_report == 'external' ? 'btn-success' : 'btn-default';?>">
                    External Report
                </a>
            </div>
        </div>
    </div>
</div>