<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .editIcon, .deleteIcon{
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .action_btn{
        display: initial !important;
        background: rgba(239,239,239) !important;
    }
    .action_btn:hover{
        text-decoration: none;
    }
    #sample_1 tbody td {
        padding: 15px;
    }
</style>
<div class="m-content">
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
                                Plant Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="plant_form" method="post" action="<?=site_url();?>admin/plant/insert">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <?php if(isset($plant_id)) { ?>
                        <input type="hidden" name="plant_id" value="<?=$plant_id;?>">
                    <?php } ?>
                    
                    <div class="m-portlet__body">
                        
                        <?php if($user_role == 4) { ?>
                            <input type="hidden" name="site_id" value="<?=$SITE_ID;?>">
                        <?php }else{ ?>

                            <?php if(isset($plant_list_menu) && $plant_list_menu !=''){ ?>
                                
                                <input type="hidden" name="plant_list_menu" value="<?=$plant_list_menu;?>">
                                
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Site Name <span class="required-star">*</span>
                                    </label>
                                    <select class="form-control m-select2" name="site_id" id="siteList" required="">
                                        <option value="">---Select Site----</option>
                                        <?php
                                        foreach ($site_list as $key => $value) {
                                        ?>
                                            <option value="<?=$value->site_id;?>" <?=isset($plant_id) && $value->site_id == $edit_data->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            <?php }else { ?>
                                <input type="hidden" name="site_id" value="<?=$site_id;?>">
                            <?php } ?>

                        <?php } ?>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Name <span class="required-star">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($plant_id) ? $edit_data->plant_name : '';?>" id="example-email-input" name="plant_name" required="">
                        </div>
                        <div class="form-group m-form__group row">
                            <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_tracking_allowed" value="1" <?=(isset($edit_data) && $edit_data->is_tracking_allowed == 1) ? "checked": ''; ?>> Allow User Tracking
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/plant/list" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body table-responsive">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Controls</th>
                        <th>Plant Name</th>
                        <?php if(isset($plant_list_menu) && $plant_list_menu !='')
                        {
                            echo "<th>Site Name</th>";
                        }
                        ?>
                        <th>
                            User Tracking Allowed
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($plant_list !=''){
                            foreach ($plant_list as $key => $value) {
                    ?>
                    <tr>
                        <td>
                            <?php $update_site_id = isset($plant_list_menu) ? "" : $value->site_id; ?>
                            <a class="btn action_btn" href="<?=site_url();?>admin/plant/list/<?=$update_site_id;?>?plant_id=<?=$value->plant_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a class="btn action_btn" href="<?=site_url();?>admin/plant/delete/<?=$value->plant_id;?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                        <td><?=$value->plant_name;?></td>
                        <?php if(isset($plant_list_menu) && $plant_list_menu !='')
                        {
                            echo "<td>".$value->site_name."</td>";
                        }
                        ?>
                        <td>
                            <?=$value->is_tracking_allowed == 1 ? "Yes" : "No";?>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            },
            {
                bSortable: false,
                aTargets: [ -2 ]
            }
        ]
    });

    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                },
                {
                    bSortable: false,
                    aTargets: [ -2 ]
                }
            ]
        });
    });
</script>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#siteList').select2({
        placeholder:"Select Site"
    }); 
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
