<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/fvf_gui_modern_ui.css">
<style>
    .hidden {
        visibility: hidden;
    }

    .sf-flow-page #sample_1 > thead,
    .sf-flow-page #sample_1 thead th,
    .sf-flow-page .dataTables_scrollHead thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border-color: #e2e8f0 !important;
    }

    .sf-flow-page .dataTables_scrollHead {
        background: #fff;
        overflow: hidden !important;
    }

    .sf-flow-page .dataTables_scrollHead table {
        margin-bottom: 0 !important;
    }

    .sf-flow-page .dataTables_scrollBody {
        border-bottom: 1px solid #e2e8f0;
        overflow-x: auto !important;
        overflow-y: auto !important;
    }

    #sample_1 tbody td,
    #sample_1 thead th {
        max-width: 400px;
        text-align: left;
    }

    th:nth-child(2), td:nth-child(2) { min-width: 350px !important; max-width: 350px !important; }
    th:nth-child(3), td:nth-child(3) { min-width: 350px !important; max-width: 350px !important; }

    .sf-flow-page .dataTables_scrollHead table,
    .sf-flow-page .dataTables_scrollBody table {
        table-layout: fixed !important;
    }

    .sf-flow-page #sample_1 thead th:nth-child(4),
    .sf-flow-page #sample_1 tbody td:nth-child(4),
    .sf-flow-page .dataTables_scrollHead thead th:nth-child(4),
    .sf-flow-page .dataTables_scrollBody tbody td:nth-child(4) {
        width: 100px !important;
        min-width: 100px !important;
        max-width: 100px !important;
        text-align: center !important;
        vertical-align: middle !important;
    }

    .sf-flow-page #sample_1 thead th:nth-child(5),
    .sf-flow-page #sample_1 tbody td:nth-child(5),
    .sf-flow-page .dataTables_scrollHead thead th:nth-child(5),
    .sf-flow-page .dataTables_scrollBody tbody td:nth-child(5) {
        width: 160px !important;
        min-width: 160px !important;
        max-width: 160px !important;
        text-align: center !important;
        vertical-align: middle !important;
    }

    .sf-flow-page tbody td.sf-flow-col-center .sf-controls-actions {
        display: inline-flex;
        justify-content: center;
        width: 100%;
    }

    .sf-flow-page tbody td.sf-flow-col-center .m-switch {
        display: inline-flex;
        justify-content: center;
    }

    div.dt-buttons {
        right: 0 !important;
    }

    /* Back button — match Activity Detail screen */
    .sf-list-page-head .activity-detail-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        height: auto;
        min-height: 32px;
        border-radius: 6px;
        border: 1px solid #5570F1;
        background: transparent;
        color: #5570F1;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        text-transform: none;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        box-shadow: none;
        flex-shrink: 0;
        margin-left: auto;
    }
    .sf-list-page-head .activity-detail-back-btn:hover {
        background: rgba(85, 112, 241, 0.06);
        border-color: #5570F1;
        color: #4461E8;
        text-decoration: none;
    }
    .sf-list-page-head .activity-detail-back-btn__chev {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
    }
</style>
<div class="m-content sf-flow-page">
	<div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-list-page-header-card">
		<div class="m-portlet__head sf-list-page-head">
			<div class="m-portlet__head-caption sf-list-page-head__inner">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text sf-page-head">
						<span class="sf-page-head__icon">
							<img src="<?= site_url(); ?>assets/image_used/document-text.svg" alt="">
						</span>
						<span class="sf-page-head__text">
							Secondary Form List (<?=$main_form->fvf_main_form_name;?>)
						</span>
					</h3>
				</div>
                <a href="<?=site_url('admin/formviaform/gui/flow');?>" class="activity-detail-back-btn">
                    <span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                    Back
                </a>
			</div>
		</div>
    </div>
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="m-portlet m-portlet--mobile rounded-12 sf-list-page-table-card">
		<div class="m-portlet__body sf-flow-table-area sf-flow-table-area--loading" id="sf_secondary_form_table_container">
            <div id="sf_secondary_form_table_skeleton" class="sf-flow-table-skeleton" aria-hidden="true">
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%;">
                <thead>
                    <tr>
                        <th>
                            <?php if($isEditIconAvailable){ ?>
                            <div class="sf-id-cell sf-id-cell--head">
                                <div class="m-checkbox-list">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" rel="" id="selectAll"/>
                                        <span></span>
                                    </label>
                                </div>
                                <span class="sf-id-cell__label">ID</span>
                            </div>
                            <?php } else { ?>
                            ID
                            <?php } ?>
                        </th>
                        <th>Form Name</th>
                        <th>Assigned Users</th>
                        <th>Status</th>
                        <th>Controls</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($secondary_forms as $rowindex => $row) : ?>
                        <?php 
                            $assignedUsers = $this->User->getUsernamesFromIds($row->assigned_users); 
                        ?>
                        <tr>
                            <td>
                                <div class="sf-id-cell">
                                    <?php if($isEditIconAvailable){ ?>
                                    <div class="m-checkbox-list">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" class="rowCheckbox" value="<?=$row->fvf_main_form_id?>"/>
                                            <span></span>
                                        </label>
                                    </div>
                                    <?php } ?>
                                    <span class="sf-id-cell__id"><?=$row->fvf_main_form_id?></span>
                                </div>
                            </td>
                          
                            <td>
                                <span><?=$row->fvf_main_form_name?> </span>
                            </td>
                            <td>
                                <?php
                                    $assignedUsersData = $assignedUsers;
                                    if ($assignedUsersData != null && trim($assignedUsersData) !== '') {
                                        $users = array_values(array_filter(array_map('trim', explode(',', $assignedUsersData))));
                                        if (!empty($users)) {
                                            $maxVisible = 3;
                                            $listId = 'assigned_users_' . $row->fvf_main_form_id;
                                            $hiddenCount = count($users) - $maxVisible;
                                            ?>
                                            <div class="sf-user-list" data-column="assigned_users" data-list-id="<?= htmlspecialchars($listId); ?>" data-export="<?= htmlspecialchars($assignedUsersData); ?>">
                                                <?php foreach ($users as $index => $name) : ?>
                                                    <?php $isHidden = $index >= $maxVisible; ?>
                                                    <span class="sf-user-chip<?= $isHidden ? ' sf-user-chip--collapsible' : ''; ?>"<?= $isHidden ? ' style="display:none;"' : ''; ?>><?= htmlspecialchars($name); ?></span>
                                                <?php endforeach; ?>
                                                <?php if ($hiddenCount > 0) : ?>
                                                    <a href="#" class="sf-user-list__toggle sf-user-list__toggle--more" data-list-id="<?= htmlspecialchars($listId); ?>" data-more-count="<?= (int) $hiddenCount; ?>">+<?= (int) $hiddenCount; ?> more</a>
                                                <?php endif; ?>
                                            </div>
                                            <?php
                                        }
                                    }
                                ?>
                            </td>
                            <td>
                                <span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="secondary_form_status" name="secondary_form_status" rel="<?=$row->fvf_main_form_id?>" <?=($row->fvf_main_form_status == 0 ? 'checked' : '');?> >
                                        <span></span>
                                    </label>
                                </span>
                            </td>
                            <td>
                                <div class="sf-controls-actions">
                                    <?php 
                                    //@mitesh@30042026#BulkAddRemoveFormUsers - Condition added
                                    if($isEditIconAvailable){ 
                                    ?>
                                    <a class="ctrl-icon users_mainform_model" href="javascript:void(0)" rel="<?=$row->fvf_main_form_id?>" title="Edit Form Users"><img src="<?= site_url(); ?>assets/image_used/Manage.svg" alt=""></a>
                                    <?php
                                    }
                                    ?>
                                    <a class="ctrl-icon" href="javascript:void(0)" onclick="openFormNameModal(<?=$row->fvf_main_form_id?>, '<?=$row->fvf_main_form_name?>')" title="Edit Form Name"><img src="<?= site_url(); ?>assets/image_used/form-edit.svg" alt=""></a>
                                    <a class="ctrl-icon" href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?=$row->fvf_main_form_id?>?is_secondary=1" title="Section"><img src="<?= site_url(); ?>assets/image_used/view.svg" alt=""></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                </tbody>
            </table>
	    </div>
    </div>
</div>	

<!-- @Nilesh@23032026 - ##workflowassignusers -->
<div class="modal fade sf-user-modal" id="users_mainform_model" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-mode="assign">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content sf-user-modal__content">
            <div class="modal-header sf-user-modal__header">
                <div class="sf-user-modal__header-inner">
                    <div class="sf-user-modal__icon" id="modal_icon">
                        <img src="<?= site_url(); ?>assets/image_used/Manage.svg" width="22" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-user-modal__title" id="modal_title">Assign Users</h3>
                        <p class="sf-user-modal__subtitle" id="modal_subtitle">Select users to assign to this secondary form</p>
                    </div>
                </div>
                <button type="button" class="close sf-user-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-user-modal__body">
                <div class="users_mainform_model_div"></div>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!--@Nilesh@23032026 - Edit Form Name modal -->
<div class="modal hide fade sf-formname-modal" role="dialog" aria-labelledby="edit_formName_modal" aria-hidden="true" id="edit_formName_modal">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content sf-formname-modal__content">
            <div class="modal-header sf-formname-modal__header">
                <div class="sf-formname-modal__header-inner">
                    <div class="sf-formname-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/form-edit.svg" width="20" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-formname-modal__title">
                            <span class="clonning_checksheet_name">Edit Form Name</span>
                        </h3>
                        <p class="sf-formname-modal__subtitle">Update the secondary form display name</p>
                    </div>
                </div>
                <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-formname-modal__body">
                <form method="post" id="form_name_edit">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="form_id">
                    <div class="sf-formname-modal__field">
                        <label class="clone-text" for="formName">Form Name</label>
                        <input type="text" class="form-control m-input" name="formName" id="formName" placeholder="Enter form name">
                        <input type="hidden" name="formId" id="formId">
                        <div class="remark_error"></div>
                    </div>
                    <div class="sf-formname-modal__footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success continue1">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--/ Edit Form Name modal -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<style type="text/css">
    .sf-flow-page .sf-flow-table-area {
        --sf-flow-row-gutter: 12px;
    }

    .sf-flow-page .sf-flow-table-area .dataTables_wrapper > .d-flex,
    .sf-flow-page .sf-flow-table-area .dataTables_wrapper > .sf-flow-table-main > .d-flex {
        padding-left: var(--sf-flow-row-gutter) !important;
    }

    .sf-flow-page #sample_1_filter label {
        position: relative !important;
        display: block !important;
        width: 100%;
        max-width: 320px;
        margin-bottom: 0 !important;
    }

    .sf-flow-page #sample_1_filter img {
        display: none !important;
    }

    .sf-flow-page #sample_1_filter input[type="search"] {
        box-sizing: border-box !important;
        width: 100% !important;
        min-width: 260px !important;
        height: 40px !important;
        padding: 0 16px 0 48px !important;
        margin-left: 0 !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        background-color: #fff !important;
        background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
        background-repeat: no-repeat !important;
        background-position: 16px center !important;
        background-size: 16px 16px !important;
        font-size: 14px !important;
        color: #1f2937 !important;
    }

    .sf-flow-page #sample_1_filter input[type="search"]::placeholder {
        color: #94a3b8;
    }

    .sf-flow-page #sample_1_filter input[type="search"]:focus {
        outline: none;
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
</style>

<script type="text/javascript">
    function wrapSfDataTableFooter(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $scroll = $wrapper.children('.dataTables_scroll').first();
        if ($scroll.length && !$scroll.parent().hasClass('sf-dt-table-panel')) {
            $scroll.wrap('<div class="sf-dt-table-panel"></div>');
        }

        var $main = $wrapper.children('.sf-flow-table-main').first();
        if (!$main.length) {
            $main = $('<div class="sf-flow-table-main"></div>');
            $wrapper.prepend($main);
        }

        $wrapper.children('.d-flex').appendTo($main);
        $wrapper.children('.sf-dt-table-panel').appendTo($main);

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

        $wrapper.find('.dataTables_processing').appendTo($main.find('.sf-dt-table-panel').first().length
            ? $main.find('.sf-dt-table-panel').first()
            : $main);
    }

    function syncSfFlowTableHorizontalScroll(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $scrollBody = $wrapper.find('.dataTables_scrollBody');
        var $scrollHead = $wrapper.find('.dataTables_scrollHead');

        if (!$scrollBody.length || !$scrollHead.length) {
            return;
        }

        var $bodyTable = $scrollBody.find('table');
        var $headTable = $scrollHead.find('table');
        var $bodyFirstRow = $scrollBody.find('tbody tr:first td');
        var $headCells = $headTable.find('thead th');

        if ($bodyFirstRow.length && $headCells.length) {
            $bodyFirstRow.each(function(index) {
                var width = $(this).outerWidth();
                if (width > 0) {
                    $headCells.eq(index).outerWidth(width);
                }
            });
            $headTable.outerWidth($bodyTable.outerWidth());
        }

        $scrollHead.scrollLeft($scrollBody.scrollLeft());

        $scrollBody.off('scroll.sfFlowSync').on('scroll.sfFlowSync', function() {
            $scrollHead.scrollLeft(this.scrollLeft);
        });
    }

    function syncSecondaryFormTableLayout() {
        var table = $('#sample_1').DataTable();
        table.columns.adjust();
        syncSfFlowTableHorizontalScroll('#sample_1');
    }

    function getSecondaryFormTableScrollY() {
        return (window.innerHeight - 300) + 'px';
    }

    var sfSecondaryFormTableSkeletonHidden = false;

    function hideSfSecondaryFormTableSkeleton() {
        if (sfSecondaryFormTableSkeletonHidden) {
            return;
        }
        sfSecondaryFormTableSkeletonHidden = true;
        $('#sf_secondary_form_table_skeleton').remove();
        $('#sf_secondary_form_table_container').removeClass('sf-flow-table-area--loading');
    }

    $('#sample_1').DataTable({
        ordering: false,
        autoWidth: false,
        scrollY: getSecondaryFormTableScrollY(),
        scrollX: true,
        scrollCollapse: true,
        paging: true,
        columnDefs: [
            { targets: 0, width: '120px', orderable: false },
            { targets: 1, width: '350px' },
            { targets: 2, width: '350px' },
            { targets: 3, width: '100px', className: 'sf-flow-col-center', orderable: false },
            { targets: 4, width: '160px', className: 'sf-flow-col-center', orderable: false }
        ],
        dom: '<"d-flex justify-content-between align-items-center"f<"assignUserWrapper">>rtlip', //@mitesh@30042026#BulkAddRemoveFormUsers
        buttons: [
            // //'excel'
            // {
            //     extend: 'excelHtml5',
            //     text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
            //     titleAttr: 'Excel',
            // }
        ],
        "language": {
            "search": "",
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 10,
        initComplete: function() {
            //@mitesh@30042026#BulkAddRemoveFormUsers
            <?php if($isEditIconAvailable){ ?>
            $('.assignUserWrapper').html(`
                <button type="button" id="assignUserBtn" class="users_mainform_model sf-bulk-user-btn sf-bulk-user-btn--assign" rel="bulk_add"
                    title="Assign Users">
                    <img src="<?= site_url(); ?>assets/image_used/Manage.svg" alt="">
                    <span>Assign Users</span>
                </button>
                <button type="button" id="removeUserBtn" class="users_mainform_model sf-bulk-user-btn sf-bulk-user-btn--remove" rel="bulk_remove"
                    title="Remove Users">
                    <img src="<?= site_url(); ?>assets/image_used/minus-square.svg" alt="">
                    <span>Remove Users</span>
                </button>
            `);
            <?php } ?>

            wrapSfDataTableFooter('#sample_1');

            var $searchInput = $('#sample_1_filter input[type="search"]');
            $('#sample_1_filter img').remove();
            $searchInput.attr('placeholder', 'Search');

            syncSecondaryFormTableLayout();
        },
        drawCallback: function() {
            hideSfSecondaryFormTableSkeleton();
            wrapSfDataTableFooter('#sample_1');
            syncSecondaryFormTableLayout();
        },
        "lengthMenu": [10, 50, 100, 200, 500],
    });

    $(window).on('resize.sfSecondaryFormTable', function() {
        if ($.fn.DataTable.isDataTable('#sample_1')) {
            syncSecondaryFormTableLayout();
        }
    });

    $(document).on('click', '.sf-user-list__toggle--more', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var listId = $btn.data('list-id');
        var $list = $('.sf-user-list[data-list-id="' + listId + '"]');
        var hiddenCount = $btn.data('more-count');
        var isExpanded = $btn.hasClass('is-expanded');

        if (isExpanded) {
            $list.find('.sf-user-chip--collapsible').hide();
            $btn.text('+' + hiddenCount + ' more').removeClass('is-expanded');
        } else {
            $list.find('.sf-user-chip--collapsible').css('display', 'inline-block');
            $btn.text('Show less').addClass('is-expanded');
        }
    });
    
    $(document).on('change', '.secondary_form_status', function(e) {
        var $this = $(this);
        var fvf_main_form_id = $this.attr("rel");
        var isChecked = $this.prop('checked');
        var statusAction = isChecked ? 'Enable' : 'Disable';
        var previousChecked = !isChecked;
        var isEnable = statusAction === 'Enable';
        var confirmColor = isEnable ? '#10b981' : '#f59e0b';
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon ' + (isEnable ? 'is-enable' : 'is-disable') + '">'
            + (isEnable ? '&#10003;' : '&#9888;')
            + '  </div>'
            + '  <span class="sf-status-popup__badge ' + (isEnable ? 'is-enable' : 'is-disable') + '">' + statusAction + ' Form</span>'
            + '  <h3 class="sf-status-popup__title">Are you sure?</h3>'
            + '  <p class="sf-status-popup__text">You are about to <strong>' + statusAction.toLowerCase() + '</strong> this secondary form. Do you want to continue?</p>'
            + '</div>';

        Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: 'Yes, ' + statusAction,
            cancelButtonText: 'Cancel',
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        }).then(function(result) {
            if (result.isConfirmed) {
                var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
                $.ajax({
                    type: 'POST',
                    url: '<?= site_url('admin/formviaform/secondary/form/status'); ?>',
                    data: {
                        status: statusAction,
                        id: fvf_main_form_id,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: 'Form has been ' + statusAction.toLowerCase() + 'd successfully.',
                            confirmButtonColor: '#10b981',
                            customClass: {
                                popup: 'sf-status-swal sf-status-swal-result'
                            }
                        });
                    },
                    error: function() {
                        $this.prop('checked', previousChecked);
                        Swal.fire({
                            icon: 'error',
                            title: 'Something went wrong',
                            text: 'Unable to update form status. Please try again.',
                            confirmButtonColor: '#ef4444',
                            customClass: {
                                popup: 'sf-status-swal sf-status-swal-result'
                            }
                        });
                    }
                });
            } else {
                $this.prop('checked', previousChecked);
            }
        });
    });

    // @Nilesh@23032026##-workflowassignusers
    $(document).on("click", '.users_mainform_model', function(){
        var fvf_main_form_id = $(this).attr("rel");
        
        //@mitesh@30042026#BulkAddRemoveFormUsers
        var is_bulk = false;
        var bulk_type = "";
        if(fvf_main_form_id == 'bulk_add' || fvf_main_form_id == 'bulk_remove'){
            is_bulk = true;
            bulk_type = fvf_main_form_id;
            let selectedIds = [];

            $('.rowCheckbox:checked').each(function () {
                selectedIds.push($(this).val());
            });

            fvf_main_form_id = selectedIds.join(",");
        }
        //end@mitesh@30042026#BulkAddRemoveFormUsers
        if (fvf_main_form_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiNewController/getFormAssignedUsers',
                data: {
                    fvf_main_form_id: fvf_main_form_id,
                    is_bulk: is_bulk?1:0, //@mitesh@30042026#BulkAddRemoveFormUsers
                    bulk_type: bulk_type, //@mitesh@30042026#BulkAddRemoveFormUsers
                },
                success: function(response) {
                    var isRemove = bulk_type === 'bulk_remove';
                    var modalMode = isRemove ? 'remove' : 'assign';
                    var modalTitle = isRemove ? 'Remove Users' : 'Assign Users';
                    var modalSubtitle = isRemove
                        ? 'Select users you want to remove from the selected form(s)'
                        : (is_bulk ? 'Select users to assign across the selected form(s)' : 'Select users to assign to this secondary form');

                    $('#users_mainform_model').attr('data-mode', modalMode);
                    $('#modal_title').text(modalTitle);
                    $('#modal_subtitle').text(modalSubtitle);
                    $(".users_mainform_model_div").html(response);
                    $(".users_mainform_model_div .sf-user-submit-btn").text(isRemove ? 'Remove Users' : 'Assign Users');
                    $('#users_mainform_model').modal('toggle');
                },
            });
        }
    });
    // end
    // @gunjan@09072024 - function for open popup to update form name
    function openFormNameModal(formId, formName) {
        $('#formName').val(decodeURIComponent(formName)); 
        $('#formId').val(formId);
        $("#edit_formName_modal").modal("show");
    }

    //@gunjan@09072024- Update form name with model
    $(document).on('submit', '#form_name_edit', function(e) {
        e.preventDefault();
    });
    $(document).on('click', '.continue1', function(e) {
        e.preventDefault();
        var fvf_main_form_id = $('#formId').val();
        var newfname = $('#formName').val();
        if (newfname !== '') {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiNewController/secondaryFormNameUpdate',
                data: {
                    linked_main_form: '<?= $linked_main_form; ?>',
                    fn_id: fvf_main_form_id,
                    new_form_name: newfname
                },
                success: function(response) {
                // 2. Now that the DB is updated, reload the page
                location.reload();
                },
                error: function() {
                    alert("Something went wrong. Please try again.");
                }
            });
        } 
    });
    //@end
</script>

<!-- //@mitesh@30042026#BulkAddRemoveFormUsers -->
<script>
    $(document).on('change', '#selectAll', function() {
        $('.rowCheckbox').prop('checked', $(this).prop('checked'));
    });

    $(document).on('change', '.rowCheckbox', function() {
        if ($('.rowCheckbox:checked').length === $('.rowCheckbox').length) {
            $('#selectAll').prop('checked', true);
        } else {
            $('#selectAll').prop('checked', false);
        }
    });

    $(document).on('change', '.rowCheckbox, #selectAll', function () {
        let anyChecked = $('.rowCheckbox:checked').length > 0;

        if (anyChecked) {
            $('#assignUserBtn, #removeUserBtn').addClass('is-visible');
        } else {
            $('#assignUserBtn, #removeUserBtn').removeClass('is-visible');
        }
    });

    $(document).on('change', '#selectAll', function () {
        $('.rowCheckbox').prop('checked', this.checked).trigger('change');
    });

    $(document).on('change', '.rowCheckbox', function () {
        $('#selectAll').prop(
            'checked',
            $('.rowCheckbox:checked').length === $('.rowCheckbox').length
        );
    });
</script>
<!-- //end@mitesh@30042026#BulkAddRemoveFormUsers -->



