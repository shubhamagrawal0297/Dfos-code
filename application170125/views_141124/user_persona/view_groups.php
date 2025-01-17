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
</style>
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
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
                </div>
                <div class="m-portlet__body">
                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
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
                                        <i rel="<?= $group->id ?>" class="flaticon-edit-1 editUserGroupBtn" title="Edit"></i>
                                        <!-- <a href="<?= site_url() ?>admin/user/group/delete/<?= $group->id ?>" onclick="return confirm('Are you sure you want to delete this group??..!!')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a> -->
                                        <a href="<?= site_url()?>admin/user-persona/group/delete/<?= $group->id ?>" class="delete-group" data-id="<?= $group->id ?>" onclick="return confirm('Are you sure want to delete?')" title="Delete">
                                            <i class="fa fa-trash-o deleteIcon"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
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
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
    $(document).ready(function() {
        $(".screen_type").select2({
            placeholder: "Select Screen", // Placeholder text
        });

        $('#sample_1').DataTable();
    });
</script>
<script>
    $("#sample_1").on("click", ".editUserGroupBtn", function(e){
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