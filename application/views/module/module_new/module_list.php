<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<style type="text/css">
    a.moduleImage.active {
        background-color: darkgrey;
    }

    .module_image_preview {
        background-color: lightgrey;
        width: 40px;
        height: 40px;
        margin-top: 10px;
        border: 1px solid;
    }

    a#linkedit:hover {
        text-decoration: none;
    }

    td img {
        /* filter: invert(1); */
        /*@gunjan@02072024-To fix background color on listing page */
        filter: invert(0);
    }

    /* td:nth-child(3) {
        text-align: center;
    } */

    #sample_1 thead th {
        max-width: 1050px !important;
        min-width: 100px !important;
        white-space: normal;
    }

    /* #sample_1 thead th#md_dashboard {
        max-width: 1500px !important;
        min-width: 1050px !important;
        white-space: normal;
    }

    #sample_1 tbody td {
        max-width: 1050px !important;
        min-width: 100px !important;
        white-space: normal;
    }

    #sample_1 tbody td#md_dashboard {
        max-width: 1500px !important;
        min-width: 1050px !important;
        white-space: normal;
    } 

    #sample_1 tbody td#md_dashboard {
        max-width: 1500px !important;
    }*/

    #sample_1>thead {
        background: rgb(17, 28, 49) !important;
        color: white !important;
        vertical-align: middle !important;
        border: 0 !important;
    }

    div.dataTables_scrollBody {
        max-height: 140vh !important;
        max-width: 100% !important;
    }

    .dt-buttons {
        margin-left: 10px !important;
    }
    /* @maulik@13-08-2024 - text overlapping issue */
    #sample_1>tbody>tr>td {
        word-break: break-all;
    }
    /* end@maulik */
    .action-switch {
		float: right;
		margin-top: -50px;
	}
</style>
<div class="m-content">
    <!-- <div class="mb-4" style="text-align: right;">
        <a href="<?= site_url(); ?>admin/module/new/list" class="btn btn-secondary mr-3">Switch To Old</a>
    </div> -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span>
                    <h3 class="m-portlet__head-text">Module List</h3>
                </div>
                <div class="action-switch">
                    <a href="<?= site_url('admin/module/info/data/view'); ?>" class="btn btn-primary">Module Info Report</a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <!--   <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div> -->
                <div class="table-responsive">
                    <table id="sample_1" class="table table-bordered display nowrap" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th title="Field #2">Module Name</th>
                                <th>Module Type</th>
                                <th>Module Image</th>
                                <!-- <th>Department</th> -->
                                <!-- <?php if ($user_role != 5) : ?>
                                    <th>IOT Tab</th>
                                <?php endif; ?> -->
                                <?php if ($user_role != 5) : ?>
                                    <!-- <th>Module Status</th> -->
                                    <!-- <td>Module Dashboard Status</td> -->
                                <?php endif; ?>
                                <!-- <th>Email notification</th> -->
                                <th id="md_dashboard" title="Field #4">Action</th>
                                <th>Go Live</th> <!--//@kiran@09072025 - send mail button - Send mail to all users of module-->
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
</div>
<!-- form via form module settings  -->
<div class="modal fade" id="modulesettingmodel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Module Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modulesetting_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end -->
<!-- user assign module  -->
<div class="modal fade" id="userassignmodel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Users
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="moduleuser_div"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end  -->
<!-- iot dashboard config  -->
<div class="modal fade" id="module_dashboard_list" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Things Connect Performance Dashboard
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="dashboard_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end -->
<!-- things connect report config  -->
<div class="modal fade" id="module_reports_list" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Things Connect IOT(Performance) Reports
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="report_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- consumption report setting  -->
<div class="modal fade" id="consumption_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width:1100px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Consumption Report Setting
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="consumption_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end  -->
<!-- Iot Dashboard style  -->
<div class="modal fade" id="iotdashboardstyle" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Update Dashboard
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="iotdashboardstyle_div"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end  -->

<!-- form report shwo model  -->
<div class="modal fade" id="fvf_report-model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Form Via Form Reports
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="fvf-report-div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- form via form dashbaord style  -->
<div class="modal fade" id="formviaformdashbaordstylemodel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Dashboard Style
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="formviaformdashbaordstyle_div"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- material report config model  -->
<div class="modal fade" id="material_reports_list" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Material Reports
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="material_report_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- location config model  -->
<div class="modal fade" id="modulelocationModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Update Module Resource Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modulelocation_div"></div>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
    $('.DynamicSelect').select2();
    $(document).ready(function() {
        ajaxTableLoad();
    });
    base_url = '<?= site_url(); ?>';

    function ajaxTableLoad(is_filter = null) {
        var showAdminColumns = <?php echo ($user_role != 5) ? 'true' : 'false'; ?>;
        $('#sample_1').dataTable({
            order: [],
            dom: 'lBfrtip',
            scrollX: true,
            buttons: [
                'excel'
            ],
            scrollCollapse: true,
            scrollY: '50vh',
            scrollX: '50vh',
            pageLength: 10,
            "drawCallback": function(settings) {
                // $(".audit_date_cls").datepicker();
            },
            "lengthMenu": [10, 50, 100, 200, 500, 1000, 2000],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/module/ModuleController/listFilter',
                'data': function(data) {},

            },
            'deferRender': true,
            'columns': [{
                    data: 'module_id'
                },
                {
                    data: 'module_name'
                },
                {
                    data: 'md_type'
                },
                {
                    data: 'image_main_url',
                    render: function(data, type, row) {
                        var fallback = '<?= base_url(THUMB_IMAGE) #//@mitesh@10072025#ModuleThumbImage ?>';

                        // If data is null, empty, or not a string, use fallback directly
                        if (!data || typeof data !== 'string' || data.trim() === '') {
                            return "<img src='" + fallback + "' width='50' height='50'/>";
                        }

                        // Else use normal image with onerror fallback
                        return "<img src='" + data + "' onerror=\"this.onerror=null; this.src='" + fallback + "';\" width='50' height='50'/>";
                    }
                },
                // {
                //     data: 'module_department_name'
                // },
                // {
                //     data: '',
                //     visible: showAdminColumns,
                //     render: function(data, type, detail, meta) {
                //         let html_action = '';
                //         html_action = `<span> ${detail.is_iot_tab}<span>`;
                //         return html_action;
                //     }
                // },
                // {
                //     data: '',
                //     visible: showAdminColumns,
                //     render: function(data, type, detail, meta) {
                //         var html_action = '';
                //         var md_status = "";
                //         if (detail.module_status && detail.module_status == 0) {
                //             md_status = 'checked="checked"';
                //         }
                //         html_action += `<input type="checkbox" value="${detail.module_status}" ${md_status} onclick="moduleassign_status_change(this);" id="moduleassign_status_change" style="width:18px;height:18px;" rel="${detail.module_id}" name="moduleassign_status_change">`;
                //         return html_action;
                //     },
                // },
                // {
                //     data: '',
                //     visible: showAdminColumns,
                //     render: function(data, type, detail, meta) {
                //         var html_action = '';
                //         var md_status = "";
                //         if (detail.module_dashboard_status && detail.module_dashboard_status == 0) {
                //             md_status = 'checked="checked"';
                //         }

                //         html_action += `<input type="checkbox" value="${detail.module_dashboard_status}" ${md_status}  onclick="moduledashboard_status_change(this);" id="moduledashboard_status_change" style="width:18px;height:18px;" rel="${detail.module_id}" name="moduledashboard_status_change">`;
                //         if (detail.module_dashboard_status && detail.module_dashboard_status == 0 && detail.module_type == 'form_via_form') {
                //             html_action += `&nbsp;&nbsp;<a href="${base_url}admin/module/edit/dashboard/label/${detail.module_id}" id="linkedit" title="Dashboard Configuration" ><i class="flaticon-settings-1"></i></a>`;
                //         }
                //         if (detail.module_dashboard_status && detail.module_dashboard_status == 0 && detail.module_type == 'audit') {
                //             html_action += `&nbsp;<a href="${base_url}admin/module/dashboard/label/edit/${detail.module_id}" id="linkedit" title="Dashboard Configuration" ><i class="flaticon-settings-1"></i></a>`;
                //             if (detail.weld_insight_status == "1") {
                //                 html_action += `&nbsp;&nbsp;<a href="${base_url}admin/weld/dashboard/label/config/${detail.module_id}" id="linkedit" title="Weld Insight Dashboard Settings" ><i class="fa fa-wpforms" style="font-size: 16px;" ></i></a>`;
                //             }
                //         }
                //         if (detail.module_dashboard_status && detail.module_dashboard_status == 0 && detail.module_type == 'things_connect_performance') {
                //             html_action += ` &nbsp;&nbsp;<a href="${base_url}admin/module/dashboard/label/resource/wise/add/${detail.module_id}" id="linkedit" title="Dashboard Configuration" ><i class="flaticon-settings-1"></i></a>`;
                //         }
                //         if (detail.module_dashboard_status && detail.module_dashboard_status == 0 && detail.module_type == 'mom') {
                //             html_action += `&nbsp;&nbsp;<a href="${base_url}admin/module/dashboard/mom/setting/${detail.module_id}" id="linkedit" title="Dashboard Configuration" ><i class="flaticon-settings-1"></i></a>`;
                //         }
                //         return html_action;
                //     },
                // },
                // {
                //     data: '',
                //     render: function(data, type, detail, meta) {
                //         var html_action = '';
                //         var md_status = "";
                //         if (detail.notification_status && detail.notification_status == '1') {
                //             md_status = 'checked="checked"';
                //         }
                //         html_action += `<input type="checkbox" value="${detail.notification_status}" ${md_status}  onchange="notification_switch(this);" id="notification_switch" style="width:18px;height:18px;" rel="${detail.module_id}" name="notification_switch">`;
                //         return html_action;
                //     },
                // },
                {
                    data: '',
                    class: 'text-center',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        var md_status = "";
                        if (detail.notification_status && detail.notification_status == '1') {
                            md_status = 'checked="checked"';
                        }
                        html_action += `<a class="btn action_btn" title="Module Info" href="${base_url}admin/module/info/${detail.module_id}"><i class="fa fa-info" style="font-size: 1.3rem;" ></i></a>`;

                        html_action += `&nbsp;&nbsp;<a class="btn action_btn" title="Edit" href="${base_url}admin/module/edit/${detail.module_id}"><i class="flaticon-edit-1"></i></a>`;

                        // html_action += `&nbsp;&nbsp;<a href="${base_url}admin/module/list/controls/${detail.module_id}" class="btn btn-primary view_controls" rel="${detail.module_id}" title="View Controls">View Controls</a>`;

                        // @Nilesh@25062025#design changes as per deep requriement
                        html_action += `&nbsp;&nbsp;<a href="${base_url}admin/module/list/controls/${detail.module_id}" class="btn action_btn view_controls" rel="${detail.module_id}" title="View Controls"><i class="flaticon-settings-1"></i></a>`;
                        // end

                        return html_action;
                    },
                },
                {   //@kiran@09072025 - send mail button - Send mail to all users of module
                    data : '',
                    class: 'text-center',
                    render: function(data, type, detail, meta) {
                        return `<button class="btn btn-sm btn-success sendMailBtn" rel="${detail.module_id}" style="background-color: #5670F1 !important;">Send Mail</button>`;
                    }
                }
            ],
            "drawCallback": function(settings) {
                $('.DynamicSelect').select2();
            },
        });
    }

    // module setting module open
    $("#sample_1").on("click", ".form_via_form_dashboard_setting", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/formDashboardSetting',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".modulesetting_div").html(response);
                    $('#modulesettingmodel').modal('toggle');
                }
            });
        }
    });

    /*module user model view */
    $("#sample_1").on("click", ".moduleusersshow", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/moduleUserModel',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".moduleuser_div").html(response);
                    $('#userassignmodel').modal('toggle');
                }
            });
        }
    });

    // iot dashboard config 
    $("#sample_1").on("click", ".dashboard_config", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/getModuleDashboard',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".dashboard_div").html(response);
                    $('#module_dashboard_list').modal('toggle');
                }
            });
        }
    });
    // thing connect report config 
    $("#sample_1").on("click", ".things_report", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/getModuleReport',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".report_div").html(response);
                    $('#module_reports_list').modal('toggle');
                }
            });
        }
    });

    /*consumtion report setting */
    $("#sample_1").on("click", ".consumption_btn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/get_consumption_setting',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".consumption_div").html(response);
                    $('#consumption_model').modal('toggle');
                }
            });
        }
    });

    /*consumtion report setting */
    $("#sample_1").on("click", ".iotdashboardstylebtn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/iotModuleDsahboardStyle',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".iotdashboardstyle_div").html(response);
                    $('#iotdashboardstyle').modal('toggle');
                }
            });
        }
    });

    /*consumtion report setting */
    $("#sample_1").on("click", ".formviaformdashboardstylebtn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/formviaformModuleDsahboardStyle',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".formviaformdashbaordstyle_div").html(response);
                    $('#formviaformdashbaordstylemodel').modal('toggle');
                }
            });
        }
    });

    /*form report model show */
    $("#sample_1").on("click", ".form_reports", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/getFormReport',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".fvf-report-div").html(response);
                    $('#fvf_report-model').modal('toggle');
                }
            });
        }
    });

    // material model report config model show 
    $("#sample_1").on("click", ".material_report", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/getMaterialReport',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".material_report_div").html(response);
                    $('#material_reports_list').modal('toggle');
                }
            });
        }
    });
    // module locaiton config model 
    $("#sample_1").on("click", ".modulelocationbtn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/moduleLocationModel',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".modulelocation_div").html(response);
                    $('#modulelocationModel').modal('toggle');
                }
            });
        }
    });

    // module status update 
    function moduleassign_status_change(thisStatus) {
        var $this = $(thisStatus);
        var assign_status;
        if ($this.is(":checked")) {
            assign_status = 'Enable';
        } else {
            assign_status = 'Disable';
        }
        var module_id = $(thisStatus).attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/module/ModuleController/moduleStatusChange',
            data: {
                status: assign_status,
                module_id: module_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    }

    // module datashboard status 
    function moduledashboard_status_change(thisStatus) {
        var module_id = $(thisStatus).attr("rel");
        var $this = $(thisStatus);
        var dashboard_status;
        if ($this.is(":checked")) {
            dashboard_status = 'Enable';
        } else {
            dashboard_status = 'Disable';
        }
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/module/ModuleController/moduleDashboardStatusChange',
            data: {
                status: dashboard_status,
                module_id: module_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    }

    // notification switch
    function notification_switch(thisStatus) {
        var $this = $(thisStatus);
        var status;
        if ($this.is(":checked")) {
            status = 'Enable';
        } else {
            status = 'Disable';
        }
        var module_id = $(thisStatus).attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/module/ModuleController/moduleNotificationStatus',
            data: {
                status: status,
                module_id: module_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    }

    //@kiran@09072025 - send mail button - Send mail to all users of module
    $(document).on('click', '.sendMailBtn', function() {
        const moduleId = $(this).attr('rel');
        Swal.fire({
            title: 'Are you sure you want to send mail to all users of this module?',
            showCancelButton: true,
            confirmButtonText: 'Yes, Send it!',
            cancelButtonText: 'No, cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: site_url + 'admin/module/ModuleController/sendMailModule',
                    type: 'POST',
                    data: {
                        module_id: moduleId
                    },
                    success: function(response) {
                        if(response){
                            Swal.fire('Mail sent successfully', '', 'success');
                        }else{
                            Swal.fire('Error sending mail', '', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error sending mail', '', 'error');
                    }
                });
            }
        });
    });
    //end@kiran

</script>