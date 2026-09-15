<?php $this->load->view("layout/header");?>
<style type="text/css">
    .info_msg_radio {
        font-size: 12px;
        font-weight: normal;
        color: red;
    }
    div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table.dataTable.no-footer { border-bottom: none !important;}
</style>

<div class="m-content">
    <!-- <div class="row">
        <div class="col-md-12"> -->
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="m-portlet m-portlet--mobile bg-white rounded-12">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text"> Data Bulk Upload </h3>
                        </div>
                    </div>
                </div>

                <?php 
                    if($this->session->flashdata('success_csv'))
                    { 
                ?>
                    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
                    </div> 
                <?php 
                    } 
                ?>

                <?php 
                    if($this->session->flashdata('error_csv'))
                    { 
                ?>
                    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
                    </div> 
                <?php 
                    } 
                ?>
                <div class="m-portlet__body">
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/iot_data_upload/insert/csv" enctype="multipart/form-data">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <div class="m-portlet__body">
                            <div class="row">
                                <div class="col-md-6"> 
                                    <div class="form-group">
                                        <input class="form-control" type="text" name="file_name" placeholder="Enter File Name" required="">
                                    </div>
                                </div>
                                <div class="col-md-6"> 
                                    <div class="form-group">
                                        <input class="form-control m-input" type="file" accept=".csv" name="iot_data" required="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="ml-3 mb-3">
                                    <button type="button" onclick="window.location.href='<?=site_url();?>admin/data_upload/sample_csv'" download="" class="btn btn-secondary downloadBtn"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" class="btn btn-success"> Submit </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <!-- </div>
    </div> -->

    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin: Search Form -->
            <!-- <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="form-group m-form__group row align-items-center">
                            <div class="col-md-4">
                                <div class="m-input-icon m-input-icon--left">
                                    <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="la la-search"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            File Name
                        </th>
                        <th title="Field #2">
                            File
                        </th>
                        <th>
                            Uploaded on 
                        </th>
                        <th>
                            Uploaded By
                        </th>
                        <th>
                            Status
                        </th>
                        <!-- <th>
                            Action
                        </th> -->

                    </tr>
                </thead>
                <tbody>
                    <?php 
                        foreach ($excel_list as $key => $value) { 

                            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                           ?>
                    <tr>
                        <td>
                            <?=$value->file_name;?>
                        </td>
                        <td>
                            <a href="<?=site_url();?>uploads/data_upload_csv/<?=$value->csv_file;?>" download class="btn btn-primary">VIEW</a>
                        </td>
                        <td><?=date("d M, Y",strtotime($value->created_at));?> | <?=date("h:i A",strtotime($value->created_at));?></td>
                        <td><?=$user_data->firstname." ".$user_data->lastname;?></td>
                        <td>
                            <span class="m-switch m-switch--outline m-switch--warning">
                                <label>
                                    <input type="checkbox" class="moduleassign_status_change" name="material_compatibility" rel="<?=$value->Id;?>" <?php if(isset($value->excel_status) && $value->excel_status == 0){ ?> checked="checked"  <?php } ?>>
                                    <span></span>
                                </label>
                            </span>
                            <!-- <input data-switch="true" class="moduleassign_status_change make-switch" rel="<?=$value->Id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->excel_status) && $value->excel_status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" > -->
                        </td>
                       <!--  <td><a href="<?=site_url();?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a></td> -->
                    </tr>  
                    <?php } ?> 
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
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
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
	button.dt-button.buttons-excel{
		margin-left:0 !important;
	}
}
</style>
<!-- @end -->
<script type="text/javascript">
    var oTable = $('#sample_1').dataTable({
        stateSave: true,
        order: [],
        "bSort":false,
        "ordering": false,
        dom: 'fBrtlip',
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                // exportOptions: {
                //     columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                // }
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!-- <script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script> -->
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
    
    $('#sample_1').on('switchChange.bootstrapSwitch', '.moduleassign_status_change', function(e, state) {
        
        var status = e.target.checked;
        var file_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/dataupload/DataUploadController/fileStatusChange',
            data:{status:status,file_id:file_id,csrf_token:csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    });
</script>