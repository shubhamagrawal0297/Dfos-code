<!-- By Maulik 12Mar2024 Created for module subscription -->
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
    
</style>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">

<div class="m-content">
    <a href="<?= site_url() ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-secondary mb-2">Back</a>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="order-history-div mt-3">
            <h5 class="m-portlet__head-text">Order History</h5>
        </div>
        <div class="m-portlet__body">
            <div class="table-responsive" style="overflow: hidden;">
                <table class="table display nowrap" id="sample_1" style="width: 100%;">
                    <thead class="thead-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Start Date</th>
                            <th>Expiry Date</th>
                            <th>PO Received</th>
                            <th>PO Amount</th>
                            <th>PO Number</th>
                            <th>Add Payment</th>
                            <th>Status</th=>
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
    var highestId = <?= $highestId; ?>;
    $('#datepicker_setdate').datepicker();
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
            'url': '<?= site_url() ?>admin/form_via_form/ModuleSubscriptionController/getModuleSubscriptionsData/',
            'data': {
				"module_id": <?= $module_id; ?>,
			},
        },
        columns: [
                // order id
                {
                    data: 'id'
                },
                // start date
                {
                    data: 'subscription_date',
                    render: function(data, type, row, meta) {
                        if(data != null && data != undefined) {
                            var date = new Date(data);
                            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: '2-digit' });
                        } else {
                            return '';
                        }
                    }
                },
                // expiry date
                {
                    data: 'expiry_date',
                    render: function(data, type, row, meta) {
                        if(data != null && data != undefined) {
                            var date = new Date(data);
                            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: '2-digit' });
                        } else {
                            return '';
                        }
                    }
                },
                // po received
                {
                    data: 'po_received_date',
                    render: function(data, type, row, meta) {
                        if(data != null && data != undefined) {
                            var date = new Date(data);
                            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: '2-digit' });
                        } else {
                            return '';
                        }
                    }
                },
                // po amount
                {
                    data: 'po_amount',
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
                // po number
                {
                    data: 'po_number',
                    render: function(data, type, row, meta) {
                        if (data > 0) {
                            return data;
                        } else {
                            return '';
                        }
                    }
                },
                // Add payment
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        if (parseInt(row.id) == parseInt(highestId)) {
                            return '<a href="<?= site_url(); ?>admin/module/module-subscription/payment/' + row.id + '" class="btn text-white add_payment_plus_icon" title="Add Payment"><i class="fa fa-plus" aria-hidden="true"></i></a>';
                        } else {
                            return '';
                        }
                    },
                    
                },
                // status
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        if (parseInt(row.id) == parseInt(highestId)) {
                            return '<a href="<?= site_url(); ?>admin/module/module-subscription/renew/' + row.id + '" class="btn text-white renew_now_btn" title="Renew Now">Renew Now</a>';
                        } else {
                            return 'Renewed';
                        }
                    },
                },
            ],
            aoColumnDefs: [{
                bSortable: false,
                // aTargets: [-1]
            }],
    });
</script>
<script>
    $('#sample_1').find('th').removeClass('sorting');
</script>