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
    <a href="<?= site_url() ?>admin/module/module-subscription/<?= $module_data->module_id ?>" class="btn btn-secondary mb-2">Back</a>
    <div class="m-portlet m-portlet--mobile">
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
                    <div class="col-6 mt-3"></div>
                    <div class="col-6 mt-3">
                        <button type="submit" class="btn default btn-success mt-4">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="payment-history-div mt-3">
            <h5 class="m-portlet__head-text">Payment History</h5>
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
<script type="text/javascript">
    $('#payment_date').datepicker();
    $('#sample_1').DataTable().destroy();
    $('#sample_1').dataTable({
        order: [],
        // dom: 'Bfrtip',
        buttons: [],
        pageLength: 10,
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',

        'ajax': {
            'url': '<?= site_url() ?>admin/module/ModuleSubscriptionPaymentController/getModuleSubscriptionsPaymentData/',
            'data': {
				"module_id": <?= $module_data->module_id; ?>,
				"subscription_id": <?= $subscription_id; ?>
			},
        },
        columns: [
                // utr no
                {
                    data: 'utr_number'
                },
                // payment amount
                {
                    data: 'payment_amount',
                    render: function(data, type, row, meta) {
                        var amount = parseFloat(data);
                        if (!isNaN(amount) && amount > 0) {
                            var po_amount = 'RS ' + amount.toLocaleString('en-IN', { maximumFractionDigits: 0 });
                            return po_amount;
                        } else {
                            return '';
                        }
                    }
                },
                // payment date
                {
                    data: 'payment_date',
                    render: function(data, type, row, meta) {
                        if(data != null && data != undefined) {
                            var date = new Date(data);
                            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: '2-digit' });
                        } else {
                            return '';
                        }
                    }
                },
            ],
            aoColumnDefs: [{
                bSortable: false,
                // aTargets: [-1]
            }],
    });
</script>
<script>
    $('#sample_1').find('th').removeClass('sorting_asc ');
</script>