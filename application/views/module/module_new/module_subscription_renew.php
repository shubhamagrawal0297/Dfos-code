<!-- By Maulik 10April2024 Created for renew module subscription -->
<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
<style>
    .renew-subs {
        padding: 10px;
        background-color: rgb(17, 28, 49);
    }

    #sample_1 thead tr th {
        width: 20% !important;
        padding: 10px;
        font-weight: 600;
        color: #111c31;
    }

    #sample_1 thead tr th,
    #sample_1 tbody tr td {
        font-size: 14px;
        padding: 10px;
        font-family: sans-serif;
    }

    .order-history-div {
        color: white;
        background-color: #111c31;
        padding-left: 8px;
        padding-top: 5px;
        padding-bottom: 3px;
        margin-bottom: 5px;
    }

    .renew_now_btn {
        padding: 8px;
        background-color: green;
        font-size: 12px;
        border-radius: 20px;
        text-decoration: none;
    }
</style>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <!-- <br> -->
    <a href="<?= site_url() ?>admin/module/module-subscription/<?= $module_data->module_id ?>" class="btn btn-white mt-20" style="width: 75px !important">Back</a>

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption" style="display:inline-flex;margin-top: 20px;width: 100%;">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h5 class="m-portlet__head-text">Module Subscription - <?= $module_data->module_name ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <form id="subscription" action="<?= site_url('admin/module/module-subscription/store'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?= $module_data->module_id ?>">
                <input type="hidden" name="subscription_id" value="<?= $subscription_id ?>">

                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label" for="setdate">Set Date</label>
                                <div class='input-group date' id='datefilter'>
                                    <input type='text' id="setdate" name="setDate" class="form-control m-input" autocomplete="off" placeholder="MM/DD/YYYY"/>
                                    <span class="input-group-addon">
                                        <i class="la la-calendar"></i>
                                    </span>
                                </div>
                                <!-- <input class="form-control m-input" type="text" id="setdate" name="setDate" value="" placeholder="MM/DD/YYYY" autocomplete="off"> -->
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label" for="expiry_date">Expiry Date</label>
                                <div class='input-group date' id='datefilter1'>
                                    <input type='text' id="expiry_date" name="expiry_date" class="form-control m-input" autocomplete="off" placeholder="MM/DD/YYYY"/>
                                    <span class="input-group-addon">
                                        <i class="la la-calendar"></i>
                                    </span>
                                </div>
                                <!-- <input class="form-control m-input" type="text" id="expiry_date" name="expiry_date" value="" placeholder="MM/DD/YYYY" autocomplete="off"> -->
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label" for="po_received_date">PO Received Date</label>
                                <div class='input-group date' id='datefilter2'>
                                    <input type='text' id="po_received_date" name="po_received_date" class="form-control m-input" autocomplete="off" placeholder="MM/DD/YYYY"/>
                                    <span class="input-group-addon">
                                        <i class="la la-calendar"></i>
                                    </span>
                                </div>
                                <!-- <input class="form-control m-input" type="text" id="po_received_date" name="po_received_date" value="" placeholder="MM/DD/YYYY" autocomplete="off"> -->
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label" for="po_number">PO Number</label>
                                <input class="form-control m-input" type="text" id="po_number" name="po_number" value="" placeholder="Enter Number" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label" for="po_amount">PO Amount</label>
                                <input class="form-control m-input" type="text" id="po_amount" name="po_amount" value="" placeholder="Enter Amount" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label" for="po_upload">PO Upload</label>
                                <input class="form-control m-input" type="file" id="po_upload" name="po_upload" accept="image/*, .pdf, .doc, .docx, .xls, .xlsx" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a class="btn btn-secondary" href="<?= site_url() ?>admin/module/module-subscription/<?= $module_data->module_id ?>">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
    $('#datefilter, #datefilter1, #datefilter2').datepicker({
        changeMonth: true,
        changeYear: true,
        yearRange: '1900:+10',
    });
    $('#setdate').datepicker();
    $('#expiry_date').datepicker();
    $('#po_received_date').datepicker();
    $('#sample_1').DataTable().destroy();
    $('#sample_1').dataTable({
        bSort: false,
        pageLength: 10,
    });
</script>
<script>
    $(document).ready(function() {
        $('#setdate').change(function() {
            var setDate = $(this).val();
            if (setDate) {
                var parts = setDate.split('/');
                if (parts.length === 3) {
                    var month = parseInt(parts[0]);
                    var day = parseInt(parts[1]);
                    var year = parseInt(parts[2]);
                    var expiryDate = new Date(year + 1, month - 1, day); // Add 1 year
                    var formattedExpiryDate = ('0' + (expiryDate.getMonth() + 1)).slice(-2) + '/' + ('0' + expiryDate.getDate()).slice(-2) + '/' + expiryDate.getFullYear();
                    $('#expiry_date').val(formattedExpiryDate);
                }
            }
        });
    });
</script>