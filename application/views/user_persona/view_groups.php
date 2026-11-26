<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .select2-dropdown {z-index: 1050 !important;}
    .form-check-input{margin-top: 3px;margin-left: -186px;}
    ._checkbox_span{margin-left: 20px;}
    .row_margin10{margin-top: 10px;}
    .editUserGroupBtn{ cursor: pointer; }
    #userGroupAddEditView .modal-lg {
        max-width: 550px !important;
    }
    table.dataTable.no-footer { border-bottom: none !important;}
</style>
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <!-- <div class="row">
        <div class="col-md-12"> -->
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head rounded-5 bg-white">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Manage Groups</h3>
                        </div>
                        <!-- <a href="<?= site_url()?>admin/user-persona/manage-controls" class="float-right btn btn-primary m-3">Back</a> -->
                    </div>
                    <div style="float:right;margin-top: 13px;">
                        <a href="<?= site_url()?>admin/user-persona/manage-controls" class="btn btn-secondary mb-2 ml-0">BACK</a>
                    </div>
                </div>
                <!-- <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Manage Groups
                            </h3>
                        </div>
                        
                    </div>
                    <div style="float:right;margin-top: 13px;">
                        <a href="<?= site_url()?>admin/user-persona/manage-controls" class="btn btn-secondary mb-2 ml-0">BACK</a>
                    </div>
                </div> -->
                <div class="m-portlet__body">
                    <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($group_list as $group) :
                                $user_names = $this->User->getUsernamesFromIds($group->user_ids);
                            ?>
                                <tr>
                                    <td><?= $group->id ?></td>
                                    <td><?= $group->name ?></td>
                                    
                                    <td>
                                        <div class="dropdown">
                                            <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                                <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a title="Edit" class="dropdown-item editUserGroupBtn" rel="<?= $group->id ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                                <a title="Delete" class="dropdown-item delete-group dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" data-id="<?= $group->id ?>" href="<?= site_url()?>admin/user-persona/group/delete/<?= $group->id ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <!-- </div>
    </div> -->
</div>

<div class="modal fade" id="userGroupAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          User Group Add/Edit
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="add-user-group-div"></div>
      </div>
    </div>
  </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
    $(document).ready(function() {
        $(".screen_type").select2({
            placeholder: "Select Screen", // Placeholder text
        });

        //$('#sample_1').DataTable();
        $('#sample_1').dataTable({
            "bSort":false,
            "ordering": false,
            dom: 'fBrtlip',
            order: [],
            buttons: [
                //'excel'
                
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            "drawCallback": function( settings ) {
            },
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ 0 ]
                }
            ]
        });
    });
    
</script>
<script>
    $(document).on("click", ".editUserGroupBtn", function(e){
        e.preventDefault();
        var user_group_id = $(this).attr("rel");
        addEditUserGroup(user_group_id);
    });
    function addEditUserGroup(user_group_id=null){
        $.ajax({
        type: 'get',
        url: site_url+'admin/user-persona/user-group-add',
        data:{user_group_id},
        success:function(data){
            $(".add-user-group-div").html(data);
            $('#userGroupAddEditView').modal('toggle');
        }
        });
    }
</script>