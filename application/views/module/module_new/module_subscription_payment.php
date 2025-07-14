<!-- By Maulik 10April2024 Created for renew module subscription -->
<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
<style>
    .dt-buttons {
        right: 0px !important;
    }

    .renew-subs {
        padding: 10px;
        background-color: rgb(17, 28, 49);
    }

    #sample_1 thead tr th {
        width: 100px !important;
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

    .payment-history-div {
        color: white;
        background-color: #111c31;
        padding-left: 8px;
        padding-top: 9px;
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
    <br>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a href="<?= site_url() ?>admin/module/module-subscription/<?= $module_data->module_id ?>" class="btn btn-white mb-2">Back</a>
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span>
                    <h3 class="m-portlet__head-text">Module Subscription Payment - <?= $module_data->module_name ?></h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <form id="subscription" action="<?= site_url('admin/module/module-subscription/payment/store'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="module_id" value="<?= $module_data->module_id ?>">
                <input type="hidden" name="subscription_id" value="<?= $subscription_id ?>">
                <div class="m-portlet__body pt-0">
                    <div class="row col-12">
                        <div class="col-6">
                            <label for="utr_number">UTR Number</label>
                            <input class="form-control form-control-inline" type="text" id="utr_number" name="utr_number" value="" placeholder="Enter Number" autocomplete="off" required>
                        </div>
                        <div class="col-6">
                            <label for="payment_amount">Payment Amount</label>
                            <input class="form-control form-control-inline" type="number" id="payment_amount" name="payment_amount" value="" placeholder="Enter Amount" autocomplete="off" required>
                        </div>
                        <div class="col-6 mt-3">
                            <label for="payment_date">Payment Date</label>
                            <input class="form-control form-control-inline" type="text" id="payment_date" name="payment_date" value="" placeholder="MM/DD/YYYY" autocomplete="off" required>
                        </div>


                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn default btn-success mt-4">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile ">
        <div class="m-portlet__head-caption bg-white mt-20 rounded-12 p-3" style="display:inline-flex;margin-top: 20px;width: 100%;">
            <div class="m-portlet__head-title">
                <span class="m-portlet__head-icon m--hide">
                    <i class="la la-gear"></i>
                </span>
                <h3 class="m-portlet__head-text">
                    Payment History
                </h3>
            </div>
        </div>
     
        <div class="m-portlet__body">
            <div class="table-responsive" style="overflow: hidden;">
                <table class="table display nowrap" id="sample_1">
                    <thead class="thead-light">
                        <tr>
                            <th>UTR Number</th>
                            <th>Payment Amount</th>
                            <th>Payment Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script type="text/javascript">
    $('#payment_date').datepicker();
    $('#sample_1').DataTable().destroy();
    $('#sample_1').dataTable({
        ordering: false,
        order: [],
        dom: 'fBrtlip',
        pageLength: 10,
        processing: true,
        serverSide: true,
        serverMethod: 'post',

        ajax: {
            url: '<?= site_url() ?>admin/module/ModuleSubscriptionPaymentController/getModuleSubscriptionsPaymentData/',
            data: {
                "module_id": <?= $module_data->module_id; ?>,
                "subscription_id": <?= $subscription_id; ?>
            },
        },

        buttons: [{
            extend: 'excelHtml5',
            text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
            titleAttr: 'Excel',
            exportOptions: {
                columns: ':not(:last-child)', // Optional: excludes the last column if there's an Action column
            }
        }],

        language: {
            search: '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            searchPlaceholder: "Search",
            lengthMenu: '_MENU_ items per page',
            info: '_START_ - _END_ of _TOTAL_ items',
        },

        drawCallback: function(settings) {
            // Optional switch plugin
            $(".company_status_change").bootstrapSwitch?.();
        },

        columns: [{
                data: 'utr_number'
            },
            {
                data: 'payment_amount',
                render: function(data) {
                    var amount = parseFloat(data);
                    return (!isNaN(amount) && amount > 0) ? '₹ ' + amount.toLocaleString('en-IN', {
                        maximumFractionDigits: 0
                    }) : '';
                }
            },
            {
                data: 'payment_date',
                render: function(data) {
                    if (data) {
                        const date = new Date(data);
                        return date.toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'long',
                            day: '2-digit'
                        });
                    }
                    return '';
                }
            }
        ],

        aoColumnDefs: [{
            bSortable: false,
            aTargets: [] // Add [-1] if last column exists and should be unsortable
        }]
    });
</script>
<script>
    $('#sample_1').find('th').removeClass('sorting_asc ');
</script>