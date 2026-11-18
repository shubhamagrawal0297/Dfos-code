<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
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
        white-space: nowrap;
        overflow: auto;
    }
    .form-control {
        border-radius: 20px;
    }
    .addLocations{
        border: 1px solid;
        text-align: center;
        width: 30px;
        height: 30px;
        line-height: 30px;
        border-radius: 20px;
        background-color: darkgray;
        color: #fff;
        cursor: pointer;
        margin-top: 2px;
        margin-left: 10px;
    }
    .multiLoc.col-md-4{ margin-bottom: 10px; }
    .removeLoc{ font-size: 20px; margin-top: 5px; }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12" style="text-align: right;">
            <a href="<?=site_url('admin/location/csv/add');?>" class="btn btn-primary" style="margin-bottom: 10px;">Bulk Resource Upload</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text" >
                                <?=$dylabels->resource_label;?> Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url();?>admin/location/insert">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <?php if(isset($location_id)) { ?>
                        <input type="hidden" name="location_id" value="<?=$location_id;?>">
                    <?php } ?>                      
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="form-group m-form__group row col-md-4 locCreate">
                                <!-- <label for="example-email-input" class="form-label">
                                    Name <span class="required-star">*</span>
                                </label> -->
                                <input class="form-control m-input" type="text" value="<?=isset($location_id) ? $edit_data->location_name : '';?>" name="location_name[]" required="" placeholder="Resource Name *">

                            </div>
                            <?php if(!isset($location_id)) { ?>
                            <div class="col-md-4">
                                <div class="fa fa-plus addLocations"></div> 
                            </div> 
                            <?php } ?>   
                        </div>
                        <div class="newCreate"></div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a  href="<?=site_url();?>admin/location/list" type="reset" class="btn btn-secondary">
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
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Controls</th>
                        <th><?=$dylabels->resource_label;?> Name</th>
                        <th><?=$dylabels->resource_label;?> Qrcode</th>
                        <th>Addition info</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($location_list){
                            foreach ($location_list as $key => $value) {
                    ?>
                    <tr>
                        <td>
                            <?php $update_plant_id = isset($location_list_menu) ? "" : $value->plant_id; ?>
                            <a class="btn action_btn" href="<?=site_url();?>admin/location/list/<?=$update_plant_id;?>?location_id=<?=$value->location_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a class="btn action_btn" href="<?=site_url();?>admin/location/delete/<?=$value->location_id;?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><i class="fa fa-trash-o deleteIcon"></i></a>
							
							<a class="btn action_btn" href="<?=site_url();?>admin/resource_allocation/list_map/<?=$value->location_id;?>" data-confirm-badge="Map" data-confirm-message="Are you sure want to Map Resource Allocation ?" data-confirm-button="Yes"><i class="fa fa-tree" style="color: #000;"></i></a>
							
							<a class="btn action_btn" href="<?=site_url();?>admin/resource_allocation/lists/<?=$value->location_id;?>" data-confirm-badge="Parameter" data-confirm-message="Are you sure want to create parameter to resource ?" data-confirm-button="Yes"><i class="fa fa-tag" style="color: #000;"></i></a>
							
                        </td>
                        <td><?=$value->location_name;?></td>
                        <td>
                            <?php if($value->resource_qrcode) { ?>
                            <a href="<?=site_url().QR_CODE_PATH."resources/".$value->resource_qrcode;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url().QR_CODE_PATH."resources/".$value->resource_qrcode;?>" width="30"></a>
                            <?php } ?>
                        </td>
                        <td>
                            <a class="btn btn-success" href="<?=site_url();?>admin/location/additionalinfo/add?location_id=<?=$value->location_id;?>" style="text-decoration: none;color: white;">Add/Edit Info</a>
                            </div>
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

<style type="text/css">
    #sample_1 tbody td {
        white-space: nowrap;
    }
</style>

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
            },
            {
                bSortable: false,
                aTargets: [ -3 ]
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
                },
                {
                    bSortable: false,
                    aTargets: [ -3 ]
                }
            ]
        });
    });

    $(document).on('click', '.addLocations', function(){
        $('.newCreate').append('<div class="locDiv row col-md-12"><div class="multiLoc col-md-4 ">'+$('.locCreate').html()+'</div></div>');

        //var length = $('.multiUser').length;

        $('.multiLoc').find(':input').addClass('col-md-11');

        $('.locDiv').last().append('<div class=""><span class="removeLoc fa fa-trash-o"></span></div>');
        
    });

    $(document).on('click', '.removeLoc', function(){
        $(this).parent().parent().remove();
    })
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
