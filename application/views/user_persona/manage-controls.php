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
    /* // @shiv-shankar - UI change keeping group controls inside the page on small screens */
    @media (max-width: 991px) {
        .m-portlet.m-portlet--mobile {
            overflow: hidden;
        }
        .m-portlet__head {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            height: auto !important;
            min-height: 0 !important;
            padding: 12px 16px !important;
            position: relative !important;
        }
        #btnAddUserGroup,
        .m-portlet__head > a.btn-white {
            position: static !important;
            right: auto !important;
            width: 100% !important;
            margin: 8px 0 0 !important;
            box-sizing: border-box !important;
        }
        .m-portlet__head > .col-md-4 {
            float: none !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 12px 0 0 !important;
            padding: 0 !important;
        }
        .m-portlet__head .select2-container {
            width: 100% !important;
            max-width: 100% !important;
        }
        #tableContainer {
            overflow-x: auto;
        }
    }

    @media (max-width: 991px) {
        .persona-controls-card {
            max-width: 100%;
        }
        .persona-controls-card > .m-portlet__head {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            height: auto !important;
            padding: 16px !important;
            position: relative;
        }
        .persona-controls-card > .m-portlet__head > .m-portlet__head-caption {
            order: 1;
            display: block !important;
            width: 100% !important;
        }
        .persona-controls-card .m-portlet__head-title,
        .persona-controls-card .m-portlet__head-text {
            display: block !important;
            width: 100% !important;
            height: auto !important;
            table-layout: auto !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            white-space: normal !important;
            line-height: 1.3 !important;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 {
            order: 2;
            float: none !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 12px 0 0 0 !important;
            padding: 0 !important;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 .select2-container {
            width: 100% !important;
            max-width: 100% !important;
        }
        .persona-controls-card > .m-portlet__head > #btnAddUserGroup,
        .persona-controls-card > .m-portlet__head > a.btn {
            order: 3;
            position: static !important;
            right: auto !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 10px 0 0 0 !important;
            box-sizing: border-box;
        }
        #tableContainer,
        #tableContainer .table-view,
        #tableContainer .m-portlet,
        #tableContainer form {
            max-width: 100%;
            min-width: 0;
        }
        #tableContainer .m-portlet__body {
            display: block;
            width: 100%;
            max-width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (min-width: 768px) and (max-width: 991px) {
        .persona-controls-card > .m-portlet__head {
            flex-direction: row !important;
            flex-wrap: wrap !important;
            align-items: center !important;
        }
        .persona-controls-card > .m-portlet__head > .m-portlet__head-caption {
            flex: 0 0 100%;
            margin-bottom: 12px;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 {
            flex: 1 1 auto;
            width: auto !important;
            min-width: 0;
            margin: 0 !important;
            padding: 0 !important;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 .form-group {
            margin: 0 !important;
            padding: 0 !important;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 .select2-container,
        .persona-controls-card > .m-portlet__head > .col-md-4 .select2-container--default .select2-selection--single {
            height: 38px !important;
            min-height: 38px !important;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 .select2-container--default .select2-selection--single {
            display: flex !important;
            align-items: center !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 .select2-selection__rendered {
            line-height: 36px !important;
            padding-left: 12px !important;
            padding-right: 28px !important;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 0 !important;
            bottom: 0 !important;
            height: auto !important;
            margin-top: 0 !important;
            right: 8px !important;
            left: auto !important;
            width: 1.9rem !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transform: none !important;
            line-height: 1 !important;
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 .select2-container--default .select2-selection--single .select2-selection__arrow:before {
            line-height: 1 !important;
            display: block !important;
            transform: translateY(2px);
        }
        .persona-controls-card > .m-portlet__head > .col-md-4 .select2-container--default .select2-selection--single .select2-selection__arrow b {
            position: static !important;
            margin: 0 !important;
        }
        .persona-controls-card > .m-portlet__head > #btnAddUserGroup,
        .persona-controls-card > .m-portlet__head > a.btn {
            flex: 0 0 auto;
            width: auto !important;
            height: 38px !important;
            min-height: 38px !important;
            margin: 0 0 0 10px !important;
            padding: 0 14px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-sizing: border-box !important;
            white-space: nowrap;
        }
    }
</style>
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <?php if (!empty($group_error)) : ?>
        <div class="sf-flash-banner sf-flash-banner--error alert-danger" role="alert" aria-live="polite">
            <div class="sf-flash-banner__body">
                <p class="sf-flash-banner__message"><?= htmlspecialchars((string) $group_error, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
    <?php endif; ?>
    <!-- <div class="row">
        <div class="col-md-12"> -->
            <div class="m-portlet m-portlet--mobile bg-white rounded-12 persona-controls-card">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                User Persona
                            </h3>
                        </div>
                    </div>
                    <?php /*
                    <div class="settingIcon">
                        <!-- <button type="button" class="btn btn-primary" id="btnAddUserGroup" style="float:right;margin-bottom: 4px;margin-left: 10px;"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;&nbsp;Manage Groups</button> -->
                        <a href="<?= site_url();?>admin/user-persona/manage-groups" class="ml-2 hide-controls" title="Manage Groups"> <i class="fa fa-cog  editIcon mt-2" style="color: #0f4b7e;font-size: 30px;"></i> </a>
                    </div>*/ ?>

                    <button title="Add Group" type="button" class="btn btn-white hidden mt-3" id="btnAddUserGroup" style="position: absolute; right: 205px; z-index:1; padding: 12px 18px; background-color: rgb(248, 250, 252); width: 125px;"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add Group
                    </button>
                    <a title="Show Group" href="<?= site_url();?>admin/user-persona/manage-groups" class="btn btn-white hidden mt-3" style="width: 160px; position: absolute; right: 35px; z-index:1; background-color: rgb(248, 250, 252)"><img src="<?=site_url();?>assets/image_used/user-edit.svg" width="16px" style="margin-right: 8px;">Manage groups</a>
                    
                    <?php /*
                    <div class="plusIcon">
                        <!-- <button type="button"  id="btnAddUserGroup" style="float:right;margin-bottom: 4px;margin-left: 10px;" title="Add New Group"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;&nbsp;Add Group</button> -->
                        <!-- <a href="" id="btnAddUserGroup" class="ml-2 hide-controls" title="Add Groups"> <i class="fa fa-plus  editIcon mt-2" style="color: #0f4b7e"></i> </a> -->
                        <img src="<?= site_url() ;?>/assets/image_used/plus-icon.svg" id="btnAddUserGroup" class="ml-2 hide-controls" hight="25" width="25" alt="no img" style="margin-top:-7px;">
                    </div> */ ?>
                    <div class="col-md-4" style="float: right; margin-right: 285px; margin-top: 15px;">
                        <div class="form-group">
                            <!-- <label>Group</label> -->
                            <select class="name form-control" name="name" id="name" style="width: 100%;">
                                <?php if (!empty($invalid_group)) : ?>
                                    <option value="" selected><?= htmlspecialchars('Select Group', ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endif; ?>
                                <?php foreach($group_list as $group) :?>
                                    <option value="<?= htmlspecialchars((string) $group->id, ENT_QUOTES, 'UTF-8'); ?>" <?= (empty($invalid_group) && (string) $group->id === (string) $group_id) ? 'selected' : '' ?>><?= htmlspecialchars((string) $group->name, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach;?>
                            </select>
                        </div> 
                    </div>
                </div>
                <div class="m-portlet__body">
                    <!-- <div class="col-md-12">
                        <a href="" class="btn btn-primary">Submit</a>
                    </div> -->
                    <div id="tableContainer">
                        <?php $this->load->view("user_persona/view_access_controls"); ?>
                    </div>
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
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
            var defaultUserId = groupId || <?= json_encode((string) $group_id); ?>;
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