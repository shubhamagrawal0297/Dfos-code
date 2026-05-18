<!-- //@mitesh@13052026#ChangeUserButtonForWorkspaceOnly -->
<?php $this->load->view("layout/header"); ?>

<style type="text/css">
    .dataTables_length {
        margin-right: 15px;
    }
</style>
<style type="text/css">
    .datepicker {
        z-index: 9999 !important;
    }

    .AuditView {
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
    }

    .AuditView>p {
        font-size: 13px;
    }

    .form-control1 {
        /*    display: block;*/
        /*    width: 100%;*/
        padding: 0.65rem 1.25rem;
        font-size: 1rem;
        line-height: 1.25;
        color: #495057;
        background-color: #fff;
        background-image: none;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        transition: border-color ease-in-out 0.15s, box-shadow ease-in-out 0.15s;
    }
   

    /* @maulik@20092024 ##swal */
    .swal2-icon.swal2-warning {
        font-size: 15px !important;/* Adjust the icon size as needed */
    }

    /* #@mitesh@15102025#BotRetrigger */
     /* Increase question column width */
    #sample_1 thead th:nth-child(9),
    #sample_1 tbody td:nth-child(9) {
        text-align: center;
        width: 400px !important;
        color:black
    }
    #sample_1 th:nth-child(5) {
        min-width: 250px;
    }
    #sample_1 th:nth-child(1),
    #sample_1 th:nth-child(2),
    #sample_1 th:nth-child(6),
    #sample_1 th:nth-child(9) {
        min-width: 30px !important;
        text-align: center !important;
    }

    #sample_1 th:nth-child(3){
        min-width: 150px;
    }

    #sample_1 th:nth-child(4) {
        min-width: 200px;
    }

    /* #sample_1 th:nth-child(6), */
    #sample_1 th:nth-child(7),
    /* #sample_1 th:nth-child(9), */
    #sample_1 th:nth-child(10) {
        min-width: 100px;
    }
    .btn-status{
        width: 100px !important;
    }
    button.dt-button.change-user-btn,
    button.dt-button.change-user-btn:hover,
    button.dt-button.change-user-btn:focus,
    button.dt-button.change-user-btn:active,
    button.dt-button.change-user-btn:focus:active,
    .btn:not(:disabled):not(.disabled).change-user-btn:active,
    .btn:not(:disabled):not(.disabled).change-user-btn:active:focus {
		background-color: #fff !important;
        color: #6C7D91 !important; 
        border-radius: 4px; 
        padding: 7px 26px; 
        font-size: 14px; 
        font-weight: 400; 
        width: auto; 
        height: 38px; 
        text-align: center; 
        margin-bottom: 0;
        box-shadow: none !important;
        outline: none !important;
        border-color: #ebedf2 !important;
	}
    button.dt-button.change-user-btn img {
        width: 15px;
        margin-right: 5px;
        margin-top: -2px;
    }
</style>
<form id="assignUserForm" action="<?= site_url('admin/formviaform/report/assignUser') ?>" method="POST">
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Reassign User<?= !empty($forms) ? ' - ' . $forms[0]->fvf_main_form_name : '' ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <!-- //@shraddha@27052024- multi delete -->
                        <th>
                            <div class="d-flex form-group" style="margin-top:10px">
                                <div class="m-checkbox-list">
                                    <label class="m-checkbox m-checkbox--brand">    
                                        <input type="checkbox" id="select_all" value="" style="width: 17px;height: 17px;vertical-align: top;" />
                                        <span style="margin-top: -10px;"></span>
                                    </label>
                                </div> 
                            </div> 
                        </th>
                        <th>Form</th>
                        <th>Form Type</th>
                        <th>Audit ID</th>
                        <th>Audited By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(!empty($forms)){
                        foreach($forms as $val){
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex form-group" style="margin-top:10px">
                                        <div class="m-checkbox-list">
                                            <label class="m-checkbox m-checkbox--brand">    
                                                <input type="checkbox" class="checkbox" value="<?= $val->fvf_main_audit_id; ?>" name="audit_id[]" style="width: 17px;height: 17px;vertical-align: top;">
                                                <span style="margin-top: -10px;"></span>
                                            </label>
                                        </div> 
                                    </div> 
                                </td>
                                <td><?= $val->fvf_main_form_name; ?></td>
                                <td><?= $val->linked_mainaudit_id?'Secondary Form':'Main Form'; ?></td>
                                <td><?= $val->fvf_main_audit_id; ?></td>
                                <td><?= $val->audited_by; ?></td>
                            </tr>
                            <?php
                        }
                    } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">No Audit Data Found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="consumption_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Remark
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
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>
<div class="modal fade" id="changeUserModal" tabindex="-1" role="dialog" aria-labelledby="changeUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changeUserModalLabel">Reassign User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="form-group m-form__group">
                    <label for="userSelect">Select User</label>
                    <select class="form-control form-control1" id="userSelect" name="selected_user" style="height: auto; appearance: auto; -webkit-appearance: auto;">
                        <option value="">Select a user...</option>
                        <?php if (!empty($users)) {
                            foreach ($users as $user) { ?>
                                <option value="<?= $user->user_id ?>"><?= $user->firstname . ' ' . $user->lastname ?></option>
                        <?php }
                        } ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="submitChangeUser">Submit</button>
            </div>
        </div>
    </div>
</div>
</form>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style>
    .dataTables_filter input {
        background: url("<?=site_url();?>assets/image_used/Search.svg") no-repeat 10px center;
        padding-left: 35px; /* space for icon */
        width: 250px;
    }
    div.dt-buttons{
        right: 0 !important;
    }
</style>
<script type="text/javascript">
    
    $(document).ready(function() {
        $('#sample_1').DataTable({
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                {
                    text: '<img src="<?= site_url(); ?>assets/image_used/Manage.svg"> Reassign User',
                    className: 'btn  change-user-btn',
                    action: function ( e, dt, node, config ) {
                        $('#changeUserModal').modal('show');
                    }
                }
            ],
            initComplete: function() {
                $('.change-user-btn').hide();
            },
            "language": {
                "search": "",
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            "lengthMenu": [10, 50, 100, 200, 500, 1000, 2000],
            "bSort": false,
            "ordering": false
        });

        // @shraddha27052024- multiple delete
        $('#select_all').on('click',function(){
            if(this.checked){
                $('.checkbox').each(function(){
                    this.checked = true;
                });
            }else{
                $('.checkbox').each(function(){
                    this.checked = false;
                });
            }
            toggleChangeUserBtn();
        });
        $(document).on('click', '.checkbox', function() {
            if($('.checkbox:checked').length == $('.checkbox').length){
                $('#select_all').prop('checked',true);
            }else{
                $('#select_all').prop('checked',false);
            }
            toggleChangeUserBtn();
        });//end

        function toggleChangeUserBtn() {
            if($('.checkbox:checked').length > 0) {
                $('.change-user-btn').show();
            } else {
                $('.change-user-btn').hide();
            }
        }
    });
</script>