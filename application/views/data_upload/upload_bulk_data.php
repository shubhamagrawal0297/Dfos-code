<?php $this->load->view("layout/header");?>
<style type="text/css">
    .info_msg_radio {
        font-size: 12px;
        font-weight: normal;
        color: red;
    }
</style>
<!-- <link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/datatable/jquery.dataTables.min.css"> -->

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Data Bulk Upload
                            </h3>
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
                <?php 
                 //print_r($table_data);
                // die;
                if($table_data) { ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/data_upload/insert/csv" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="col-md-3"> 
                               <div class="form-group m-form__group row">
                                  <input class="form-control" type="text" name="file_name" placeholder="Enter File Name" required="">
                                </div>
                            </div>
                            <div class="col-md-4"> 
                            <div class="form-group m-form__group row">
                                <input class="form-control m-input" type="file"  accept=".csv" name="question_csv" placeholder="Upload Question" required="">
                            </div>
                            </div>
                            <div class="col-5">
                                <!-- <button type="Submit" class="btn btn-success">
                                    Upload
                                </button> -->
                                <?php if($table_data->allow_delete == 1)
                                 {
                                    ?>
                                <button type="submit" name="allow_delete" class="btn btn-primary">Allow Delete</button>&nbsp;
                                <?php } 
                                if($table_data->allow_replace == 2)
                                   {?>
                                <button type="submit" name="allow_replace" class="btn btn-danger">Allow Replace</button> <?php } ?>&nbsp;
                                <a href="<?=site_url();?>admin/data_upload/sample_csv" class="btn btn-secondary" download>
                                    Sample CSV
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            <?php }
            else{
                ?>
                  <div class="m-portlet__body">
                        <div class="col-12 row">
                            No Table is created for this Module
                        </div>
                    </div>
                <?php 
                
             } ?>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin: Search Form -->
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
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
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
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
                         //print_r($excel_list); die; 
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
                           <input data-switch="true" class="moduleassign_status_change make-switch" rel="<?=$value->Id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->excel_status) && $value->excel_status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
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
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
    });
    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
        });
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
    
    $('#html_table').on('switchChange.bootstrapSwitch', '.moduleassign_status_change', function(e, state) {
        
        var status = e.target.checked;
        var file_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/dataupload/DataUploadController/fileStatusChange',
            data:{status:status,file_id:file_id,'csrf_token':csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    });
</script>