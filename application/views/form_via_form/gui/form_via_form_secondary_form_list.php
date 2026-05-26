<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
    .hidden{
        visibility:hidden;
    }
    /* #sample_1 tbody td, #sample_1 thead th {
        max-width: 500px !important;
        min-width: 100px !important;
        white-space: normal;
    } */

    #sample_1 tbody td, #sample_1 thead th {
        max-width: 400px;
        text-align: left;
    }
    th:nth-child(3),td:nth-child(3){ min-width: 350px !important; max-width: 350px !important; }
    th:nth-child(2),td:nth-child(2){ min-width: 350px !important; max-width: 350px !important; }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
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
                <a href="<?=site_url('admin/formviaform/gui/flow');?>" class="btn btn-white sf-page-back-btn">
                    <img src="<?= site_url(); ?>assets/image_used/arrow-left.svg" alt="">
                    <span>Back</span>
                </a>
			</div>
		</div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">  
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%;">
                <thead>
                    <tr>
                        <!-- //@mitesh@30042026#BulkAddRemoveFormUsers -->
                        <?php if($isEditIconAvailable){ ?>
                        <th>
                            <div class="d-flex form-group" style="margin-top:10px">
                                <div class="m-checkbox-list">
                                    <label class="m-checkbox m-checkbox--brand">    
                                        <input type="checkbox" rel="" id="selectAll"/>
                                        <span style="margin-top: -10px;"></span>
                                    </label>
                                </div> 
                            </div> 
                        </th>
                        <?php } ?>
                        <th>ID</th>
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
                            <!-- //@mitesh@30042026#BulkAddRemoveFormUsers -->
                            <?php if($isEditIconAvailable){ ?>
                            <td>
                                <div class="d-flex form-group" style="margin-top:10px">
                                    <div class="m-checkbox-list">
                                        <label class="m-checkbox m-checkbox--brand">    
                                            <input type="checkbox" class="rowCheckbox" value="<?=$row->fvf_main_form_id?>"/>
                                            <span style="margin-top: -10px;"></span>
                                        </label>
                                    </div> 
                                </div> 
                            </td>
                            <?php } ?>
                            <td>
                                <span><?=$row->fvf_main_form_id?></span>
                            </td>
                          
                            <td>
                                <span><?=$row->fvf_main_form_name?> </span>
                            </td>
                            <td>
                                <?php 
                                    $maxLength = 50;
                                    $data = $assignedUsers; // Your string of users

                                    if ($data != null && strlen($data) > $maxLength) {
                                        $truncated = substr($data, 0, $maxLength);
                                        ?>
                                        <div class="user-content-wrapper">
                                            <span class="truncated"><?= $truncated; ?>...</span>
                                            <span class="complete" style="display:none;"><?= $data; ?></span>
                                            <div style="margin-top:3px;">
                                                <a href="javascript:void(0);" class="show-more" style="color: #5867dd; font-weight: 500;">View More...</a>
                                            </div>
                                        </div>
                                        <?php
                                    } else {
                                        echo "<span>" . ($data ?? "") . "</span>";
                                    }
                                ?>
                                <!-- <span><?=$assignedUsers?></span> -->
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
                                <div class="d-flex">
                                    <?php 
                                    //@mitesh@30042026#BulkAddRemoveFormUsers - Condition added
                                    if($isEditIconAvailable){ 
                                    ?>
                                    <a class="mr-2 users_mainform_model" href="javascript:void(0)" rel="<?=$row->fvf_main_form_id?>" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC;" title="Edit Form Users"><img src="<?= site_url(); ?>assets/image_used/Manage.svg" width="16px"></a>
                                    <?php
                                    }
                                    ?>
                                    <a class="mr-2" href="javascript:void(0)" onclick="openFormNameModal(<?=$row->fvf_main_form_id?>, '<?=$row->fvf_main_form_name?>')" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC;" title="Edit Form Name"><img src="<?= site_url(); ?>assets/image_used/form-edit.svg" width="16px"></a>

                                    <a class="mr-2" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC;" href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?=$row->fvf_main_form_id?>?is_secondary=1" title="Section"><img src="<?= site_url(); ?>/assets/image_used/icon-eye-view5.png"  width="20px" ></a>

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
                    <input type="hidden" name="form_id">
                    <div class="sf-formname-modal__field">
                        <label class="clone-text" for="formName">Form Name</label>
                        <input type="text" class="form-control m-input" name="formName" id="formName" placeholder="Enter form name">
                        <input type="hidden" name="formId" id="formId">
                        <div class="remark_error"></div>
                    </div>
                    <div class="sf-formname-modal__footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="Submit" class="btn btn-success continue1">Submit</button>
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
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/fvf_gui_modern_ui.css">

<style type="text/css">
    div.dt-buttons {
        right: 0 !important;
    }
</style>
<script type="text/javascript">
    function wrapSfDataTableFooter(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length || $wrapper.find('.sf-dt-footer').length) {
            return;
        }

        var $meta = $('<div class="sf-dt-footer__meta"></div>');
        $wrapper.find('.dataTables_length').appendTo($meta);
        $wrapper.find('.dataTables_info').appendTo($meta);

        var $footer = $('<div class="sf-dt-footer"></div>');
        $footer.append($meta);
        $wrapper.find('.dataTables_paginate').appendTo($footer);
        $wrapper.append($footer);
    }

    $(document).ready(function () {
        $('.hidden').css('visibility', 'visible');
    });

    $('#sample_1').DataTable({
        ordering: false,
        scrollX: true,       // horizontal scroll
        scrollCollapse: true,
        paging: true,
        fixedHeader: true,
        dom: '<"d-flex justify-content-between align-items-center"f<"assignUserWrapper">>rtlip', //@mitesh@30042026#BulkAddRemoveFormUsers
        //scrollX: true,
        buttons: [
            // //'excel'
            // {
            //     extend: 'excelHtml5',
            //     text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
            //     titleAttr: 'Excel',
            // }
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 10,
        initComplete: function() {
        //  Append the QR button once the table initializes
            //@mitesh@30042026#BulkAddRemoveFormUsers
            <?php if($isEditIconAvailable){ ?>
            $('.assignUserWrapper').html(`
                <button type="button" id="assignUserBtn" class="btn btn-white users_mainform_model sf-bulk-user-btn sf-bulk-user-btn--assign" rel="bulk_add"
                    title="Assign Users">
                    <img src="<?= site_url(); ?>assets/image_used/Manage.svg" alt="">
                    <span>Assign Users</span>
                </button>
                <button type="button" id="removeUserBtn" class="btn btn-white users_mainform_model sf-bulk-user-btn sf-bulk-user-btn--remove" rel="bulk_remove"
                    title="Remove Users">
                    <img src="<?= site_url(); ?>assets/image_used/minus-square.svg" alt="">
                    <span>Remove Users</span>
                </button>
            `);
            <?php } ?>
            wrapSfDataTableFooter('#sample_1');
        },
        "lengthMenu": [10, 50, 100, 200, 500],
    });

    $(document).ready(function() {
        // Use delegation so it works even if rows are loaded via AJAX/DataTables
        $(document).on('click', '.show-more', function(e) {
            e.preventDefault();
            
            var $wrapper = $(this).closest('.user-content-wrapper');
            var $truncated = $wrapper.find('.truncated');
            var $complete = $wrapper.find('.complete');
            
            if ($complete.is(':visible')) {
                $complete.hide();
                $truncated.show();
                $(this).text('View More...');
            } else {
                $complete.show();
                $truncated.hide();
                $(this).text('View Less');
            }
        });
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



