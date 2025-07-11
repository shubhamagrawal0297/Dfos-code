<!-- By Maulik 12Mar2024 Created for module subscription -->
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
        background-color: #EEF2FF;
        color: #4F46E5;
        font-weight: 500;
        font-size: 13px;
        padding: 4px 10px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s;
        border: 1px solid #E0E7FF;
        white-space: nowrap;
    }

    .btn-add-payment:hover {
        background-color: #e0e7ff;
    }

    .btn-renew-now {
        display: inline-block;
        background-color: #DCFCE7;
        color: #16A34A;
        font-weight: 500;
        font-size: 13px;
        padding: 4px 10px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s;
        border: 1px solid #BBF7D0;
        white-space: nowrap;
    }

    .btn-renew-now:hover {
        background-color: #bbf7d0;
    }

   
   
</style>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">

<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <br>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a href="<?= site_url() ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-white mb-2">Back</a>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__head bg-white mt-20 rounded-12">
            <div class="m-portlet__head-caption" style="display:inline-flex;margin-top: 20px;width: 100%;">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Order History
                    </h3>
                </div>
            </div>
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
<?php $this->load->view("layout/newDesignJsCss"); ?>

<script type="text/javascript">
    var highestId = <?= $highestId; ?>;
    $('#datepicker_setdate').datepicker();
    $('#sample_1').DataTable().destroy();
    $('#sample_1').DataTable({
        ordering: false,
        order: [],
        dom: 'fBrtlip',
        pageLength: 10,
        processing: true,
        serverSide: true,
        serverMethod: 'post',

        ajax: {
            url: '<?= site_url() ?>admin/form_via_form/ModuleSubscriptionController/getModuleSubscriptionsData/',
            data: {
                "module_id": <?= $module_id; ?>,
            },
        },

        buttons: [{
            extend: 'excelHtml5',
            text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
            titleAttr: 'Excel',
            exportOptions: {
                columns: ':not(:last-child)',
            }
        }],

        language: {
            search: '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            searchPlaceholder: "Search",
            lengthMenu: '_MENU_ items per page',
            info: '_START_ - _END_ of _TOTAL_ items',
        },

        drawCallback: function(settings) {
            $(".company_status_change").bootstrapSwitch(); // if needed
        },

        columns: [{
                data: 'id'
            },

            // Subscription Date
            {
                data: 'subscription_date',
                render: function(data) {
                    return formatDate(data);
                }
            },

            // Expiry Date
            {
                data: 'expiry_date',
                render: function(data) {
                    return formatDate(data);
                }
            },

            // PO Received Date
            {
                data: 'po_received_date',
                render: function(data) {
                    return formatDate(data);
                }
            },

            // PO Amount
            {
                data: 'po_amount',
                render: function(data) {
                    var amount = parseFloat(data);
                    return (!isNaN(amount) && amount > 0) ? '₹ ' + amount.toLocaleString('en-IN', {
                        maximumFractionDigits: 0
                    }) : '';
                }
            },

            // PO Number
            {
                data: 'po_number',
                render: function(data) {
                    return data > 0 ? data : '';
                }
            },

            // Add Payment Button
            {
                data: null,
                render: function(data, type, row) {
                    if (parseInt(row.id) === parseInt(highestId)) {
                        return `<a href="<?= site_url(); ?>admin/module/module-subscription/payment/${row.id}" class=" btn-sm btn-add-payment">
						<span><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="12" style="margin-right: 6px;">  Add Payment</span>
					</a>`;
                    } else {
                        return '-';
                    }
                }
            },

            // Renew Now Button
            {
                data: null,
                render: function(data, type, row) {
                    if (parseInt(row.id) === parseInt(highestId)) {
                        return `<a href="<?= site_url(); ?>admin/module/module-subscription/renew/${row.id}" class=" btn-sm btn-renew-now">
						Renew Now
					</a>`;
                    } else {
                        return `<span class="badge badge-secondary">Renewed</span>`;
                    }
                }
            }
        ],

        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1, -2] // Disable sorting for action columns
        }]
    });

    // Date formatter
    function formatDate(dateStr) {
        if (dateStr != null && dateStr != undefined) {
            var date = new Date(dateStr);
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: '2-digit'
            });
        }
        return '';
    }
</script>
<script>
    $('#sample_1').find('th').removeClass('sorting');
</script>