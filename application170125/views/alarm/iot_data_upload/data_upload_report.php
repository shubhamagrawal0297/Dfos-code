<?php $this->load->view("layout/header");?>
<style type="text/css">
    .info_msg_radio {
        font-size: 12px;
        font-weight: normal;
        color: red;
    }
</style>
<!-- <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.11/css/jquery.dataTables.min.css"> -->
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
                                Data Upload File Report
                            </h3>
                        </div>
                    </div>
                </div>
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
            'excel'
        ],
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>
