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
    .plusIcon{
        float: right;
        margin-top: 23px;
        margin-right: 5px;
        cursor:pointer;
    }
    .settingIcon{
        float: right; 
        margin-top:15px;
    }
    .m-portlet .m-portlet__head { padding: 0 20px;}
</style>
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption row" style="display:flex;" >
                <div class="m-portlet__head-title col-md-6">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text mt-2">
                        User Persona
                    </h3>
                </div>
                <div class="col-md-6" style="display:inline;" >
                    <button title="Add Group" type="button" class="btn btn-white hidden mt-3" id="btnAddUserGroup" style=" background-color: rgb(248, 250, 252); width: 125px;"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add Group
                    </button>
                    <a title="Show Group" href="<?= site_url();?>admin/user-persona/manage-groups" class="btn btn-white hidden mt-3" style="width: 160px;  z-index:1; background-color: rgb(248, 250, 252)"><img src="<?=site_url();?>assets/image_used/user-edit.svg" width="16px" style="margin-right: 8px;">Manage groups</a>
                    
                    <select class="name form-control mt-3" name="name" id="name" style="width: 35%;">
                        <!-- <option></option> -->
                        <?php foreach($group_list as $group) :?>
                            <option value="<?=$group->id?>" <?= ($group->id == $group_id) ? 'selected' : '' ?>><?= $group->name ?></option>
                        <?php endforeach;?>
                    </select>
                        
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div id="tableContainer">
                <?php $this->load->view("user_persona/view_access_controls"); ?>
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<style>
    @media (max-width: 767px) {
    /* 1. Reset the header container */
    .m-portlet__head.row {
        display: block !important; /* Disables the horizontal row behavior */
        height: auto !important;
        padding: 15px !important;
    }

    /* 2. Make both column divs take 100% width */
    .m-portlet__head-caption.col-md-6,
    .m-portlet__head .col-md-6 {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        padding: 0 !important;
        display: block !important;
    }

    /* 3. Style the buttons to stack nicely */
    .m-portlet__head .btn {
        width: 100% !important;  /* Overrides the 125px/160px inline styles */
        margin-left: 0 !important;
        margin-top: 10px !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    /* 4. Style the Select box */
    .m-portlet__head select.form-control {
        width: 100% !important;
        margin-top: 10px !important;
        height: 40px !important; /* Ensure visibility */
    }
}
</style>
<script type="text/javascript">
    $(document).ready(function() {
        $("#name").select2({
            placeholder: "Select Group", // Placeholder text
        });
        
    });
</script>
<script type="text/javascript">
// #userpersona@maulik@23082024 - event to show user group form in model popup
    $("#btnAddUserGroup").on("click",function(e){
        e.preventDefault();
        addEditUserGroup();
    });
    function addEditUserGroup(user_id=null){
        $.ajax({
        type: 'get',
        url: site_url+'admin/user-persona/user-group-add',
        data:{user_id},
        success:function(data){
            $(".add-user-group-div").html(data);
            $('#userGroupAddEditView').modal('toggle');
        }
        });
    }
// @end@maulik
</script>

<script type="text/javascript">
    $(document).ready(function() {
        function getDefaultUserData(groupId = null){
            var defaultUserId = groupId || '<?=$group_id?>';
            if (defaultUserId) {
                $.ajax({
                    type: 'GET',
                    url: site_url + 'admin/user_persona/UserPersonaController/getUserGroupData/' + defaultUserId,
                    success: function(response) {
                        console.log('Response:', response); // Debugging
                        $('#tableContainer').html(response);
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        $('#tableContainer').html('<p>Error loading table. Please try again later.</p>');
                    }
                });
            } else {
                //$('#tableContainer').html('');
            }
        }

        // Load default data on page load
        getDefaultUserData();

        // Change event handler
        $('#name').on('change', function() {
            var groupId = $(this).val();
            getDefaultUserData(groupId);
        });
    });
</script>