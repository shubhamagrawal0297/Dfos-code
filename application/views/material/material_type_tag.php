<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>
<style>
    #sample_1 > thead, #sample_2 > thead{ background-color: #fff;}
    .action-switch{
        float: right;
        margin-top: -50px;
    }
    div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table.dataTable.no-footer { border-bottom: none !important;}
    </style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @bhavesh -->
    <?php $this->load->view('digital_twin_new/materials/digital_twin_material_submenu'); ?>
    <!-- End Sub header @bhavesh -->

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Add Material Tag</h3>
                </div>
                <!-- <div class="action-switch">
                    <a href="<?=site_url('admin/digital-twin-new/materials');?>" class="btn btn-secondary">Back</a>
                </div> -->
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/material/tag/store">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <?php if(isset($materialtag_id)) { ?>
                    <input type="hidden" name="materialtag_id" value="<?=$materialtag_id;?>">
                <?php } ?>
                <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label"> Material Tag </label>
                                <input placeholder="Enter Material Tag" class="form-control m-input" type="text" value="<?=isset($materialtag_id) ? $edit_data[0]->material_tag : '';?>"  name="material_tag" required="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url();?>admin/material/type/tag'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!-- <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div> -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            Material Tag
                        </th>
                        <th>
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($materialtag_list) && $materialtag_list !=''){
                            foreach ($materialtag_list as $key => $value) {
                    ?>
                    <tr>
                        <td>
                            <?=$value->material_tag;?>
                        </td>
                        <td>
                            <div class="dropdown">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a title="Edit" class="dropdown-item" href="<?=site_url();?>admin/material/type/tag?materialtag_id=<?=$value->materialtag_id;?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                    <a title="Delete" class="dropdown-item" href="<?=site_url();?>admin/material/type/tag/delete/<?=$value->materialtag_id;?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<!-- @Nilesh@22012026# mobile responsive css  -->
<style>
    div.dt-buttons{
        right: 0 !important;
    }
    @media (max-width: 767px) {
        /* Make the DataTable Search bar full width on mobile */
        .dataTables_filter {
            text-align: left !important;
            width: 100%;
        }
        .dataTables_filter label {
            width: 100%;
            display: flex !important;
            align-items: center;
        }
        .dataTables_filter input {
            width: 100% !important;
            margin-left: 10px !important;
        }

        /* Stack the Excel button and Search bar */
        .dt-buttons {
            width: 100%;
            justify-content: center;
            display: block;
            float: left !important;
        }
        
        /* Ensure the table doesn't break the container */
        .dataTables_wrapper {
            overflow-x: auto;
        }

        #sample_1_wrapper{
            margin-top: 0px;
        }
        button.dt-button.buttons-excel{
            margin-left: 0;
            margin-bottom: 0.5rem !important;
        }
        div.dt-buttons{
            float: left !important;
            text-align: left !important;
        }
        .md-filter{
            position: relative !important;
            margin-left:0px !important;
            margin-top:8px !important;
        }
        .dataTables_wrapper .dataTables_filter input{
            width: 100% !important;
        }
        #sample_1_filter img, #sample_2_filter img{
            margin-top:0px !important;
        }
      
    }
</style>
<!-- #end -->
<script type="text/javascript">
    $('#sample_1').dataTable({
        "bSort":false,
        "ordering": false,
        dom: 'fBrtlip',
        order: [],
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            "bSort":false,
            "ordering": false,
            dom: 'fBrtlip',
            order: [],
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                    }
                },
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                }
            ]
        });
    });
</script>
