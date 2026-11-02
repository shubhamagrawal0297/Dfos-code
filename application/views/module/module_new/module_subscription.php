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
    
    .top { display: flow-root; margin-top: -140px;}
	.middle { margin-top: 72px; padding: 20px; border-radius: 0px 0px 5px 5px; background-color: #fff; }
	table.dataTable.no-footer { border-bottom: none !important; }
	.resourceTbl2 th:nth-child(1), .resourceTbl2 td:nth-child(1) {
		border-left: 0px solid #E1E2E9 !important;
	}
	.resourceTbl2 th, .resourceTbl2 td {
		border-right: 0px solid #E1E2E9 !important; padding: 10px !important;
	}

</style>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">

<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <!-- <br> -->
    <!-- <a href="<?= site_url() ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-white mb-2">Back</a> -->
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__head bg-white" style="margin-top: 75px; border-radius: 5px 5px 0px 0px;">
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
            <div class="table-responsive" style="overflow: visible;">
                <table class="table display table-bordered nowrap resourceTbl2" id="sample_1" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Start Date</th>
                            <th>Expiry Date</th>
                            <th>PO Received</th>
                            <th>PO Amount</th>
                            <th>PO Number</th>
                            <th class="text-center">Add Payment</th>
                            <th class="text-center">Status</th=>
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
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
    var highestId = <?= $highestId; ?>;
    $('#datepicker_setdate').datepicker();
    $('#sample_1').DataTable().destroy();
    $('#sample_1').DataTable({
        ordering: false,
        order: [],
        dom: '<"top"fB><"middle"rt><"bottom"lip>',  //dom: 'fBrtlip',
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
                //columns: ':not(:last-child)',
                columns: [0, 1, 2, 3, 4, 5],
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
                class:'text-center',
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
                class:'text-center',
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