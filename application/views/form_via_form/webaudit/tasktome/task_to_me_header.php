<style>
    .active_btn {
        background: #007bff !important;
        color: #fff;
        border-color: #343a40 !important;
    }

    .btn.btn-secondary {
        background: white;
        border-color: #b0b2b7;
        margin-right: 5px;
    }

    label {
        margin-bottom: inherit;
    }

    .btn.active {
        border: 2px solid #000 !important;
    }

    input[type="radio"] {
        display: none;
        /* Hide the default radio button */
    }

    /* input[type="radio"] + label {
    display: inline-block;
    padding: 10px 20px;
    background-color: #ccc;
    border: 1px solid #999;
    cursor: pointer;
    border-radius: 5px;
} */

    input[type="radio"]:checked+label {
        /* background-color: #bbb; Change background color when checked */
        border: 2px solid #000;
    }
</style>
<style>
    a {
        color: inherit;
    }

    .card-title {
        color: black;
    }

    a:hover {
        color: #575962;
    }

    .card:hover {
        /* padding: 10px; */
        box-shadow: 0px 1px 7px -1px black;
        cursor: pointer;
        /* margin-bottom: 15px; */
    }

    .card {
        min-height: 200px
    }

    .pending {
        border-top: 3px solid #ffc107;
    }

    .completed {
        border-top: 3px solid #28a745;
    }

    .rejected {
        border-top: 3px solid #c90303;
    }

    .disable {
        border-top: 3px solid #777;
    }

    .modal-header .close {
        cursor: pointer;
    }

    .ttm-btn a {
        min-width: 15%;
        margin-top:10px;
    }

    /* @mitesh@10062025#Activity_List_Image_Preview */
    strong,b{
        color: #000000bd;
    }
</style>
<div class="filter row">
    <?php if ($no_header_enable == 1) {
        exit();
    } ?>
    <div class="col-md-12 pl-0 ttm-btn">
        <?php if (isset($dynamic_labels->tab_nc)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-list" class="btn btn-secondary <?= $activebtn == 'nc-list' ? 'active_btn' : '' ?>"><?= $dynamic_labels->tab_nc ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_secondaryform)) { ?>
            <?php 
            //@kiran@11022026#tableviewuisession - Store one parameter in session to check if user is coming from card view or table view
            $secondary_form_view_type = $this->session->userdata('secondary_form_view_type');
            $secondary_form_url = site_url()."admin/web/formviaform/tasktome/secondary-form-list";
            if($secondary_form_view_type && $secondary_form_view_type == "table_view"){
                $secondary_form_url = site_url()."admin/web/formviaform/tasktome/secondary-form-list-table-view";   
            }
            //@end@kiran@11022026
            ?>
            <a href="<?= $secondary_form_url; ?>" class="btn btn-secondary <?= $activebtn == 'secondary-form-list' ? 'active_btn' : '' ?>"><?= $dynamic_labels->tab_secondaryform ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_subform)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/sub-form-list" class="btn btn-secondary <?= $activebtn == 'sub-form-list' ? 'active_btn' : '' ?>"><?= $dynamic_labels->tab_subform ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_nc_audit)) { ?>
            <?php
            //@kiran@11022026#tableviewuisession - Store one parameter in session to check if user is coming from card view or table view
            $nc_audit_view_type = $this->session->userdata('nc_audit_view_type');
            $nc_audit_url = site_url()."admin/web/formviaform/tasktome/nc-audit-list";
            if($nc_audit_view_type && $nc_audit_view_type == "table_view"){
                $nc_audit_url = site_url()."admin/web/formviaform/tasktome/nc-audit-list-table-view";   
            }
            //@end@kiran@11022026
            ?>
            <a href="<?= $nc_audit_url; ?>" class="btn btn-secondary <?= $activebtn == 'nc-audit-list' ? 'active_btn' : '' ?>"><?= $dynamic_labels->tab_nc_audit ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_audit_approval)) { ?>
            <?php   
            //@kiran@11022026#tableviewuisession - Store one parameter in session to check if user is coming from card view or table view
            $audit_approval_view_type = $this->session->userdata('audit_approval_view_type');
            $audit_approval_url = site_url()."admin/web/formviaform/tasktome/approval/audit-list";
            if($audit_approval_view_type && $audit_approval_view_type == "table_view"){
                $audit_approval_url = site_url()."admin/web/formviaform/tasktome/approval/audit-list-table-view";   
            }
            //@end@kiran@11022026
            ?>
            <a href="<?= $audit_approval_url; ?>" class="btn btn-secondary <?= $activebtn == 'audit_approvals' ? 'active_btn' : '' ?>"><?= $dynamic_labels->tab_audit_approval ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_nc_approval)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-approval-list" class="btn btn-secondary <?= $activebtn == 'nc_approvals' ? 'active_btn' : '' ?>"><?= $dynamic_labels->tab_nc_approval ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_nc_audit_approval)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-audit-approval-list" class="btn btn-secondary <?= $activebtn == 'nc-audit-approval-list' ? 'active_btn' : '' ?>"><?= $dynamic_labels->tab_nc_audit_approval ?></a>
        <?php } ?>
        
        <!-- @kiran@09092025#ncassigntab_itc -->
        <?php if (isset($dynamic_labels->tab_nc_assign)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-assign-audit-list" class="btn btn-secondary <?= $activebtn == 'tab_nc_assign' ? 'active_btn' : '' ?>"><?= $dynamic_labels->tab_nc_assign ?></a>
        <?php } ?>
        <!-- @end@kiran -->

    </div>