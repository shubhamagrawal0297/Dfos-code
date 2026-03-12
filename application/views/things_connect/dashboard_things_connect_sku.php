<?php $this->load->view("layout/header");?>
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
                                Create SKU
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="que_tag_form" method="post" action="<?=site_url();?>admin/computervision/ThingsConnectController/dashboardThingsConnectSKUStore" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($sku_id)) { ?>
                        <input type="hidden" name="sku_id" value="<?=$sku_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-6 mb-2">
                                <div class="form-group m-form__group row">
                                    <label for="part_name" class="form-label">
                                        Part Name <span class="required-star">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($sku_id) ? $edit_data->part_name : '';?>" name="part_name" placeholder="Enter Part Name" required="">
                                </div>        
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-group m-form__group row">
                                    <label for="sku_no" class="form-label">
                                        SKU No. <span class="required-star">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($sku_id) ? $edit_data->sku_no : '';?>" name="sku_no" placeholder="Enter SKU No." required="">
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-group m-form__group row">
                                    <label for="die_type" class="form-label">
                                        Die Type
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($sku_id) ? $edit_data->die_type : '';?>" name="die_type" placeholder="Enter Die Type" />
                                </div>        
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-group m-form__group row">
                                    <label for="die_name" class="form-label">
                                        Die Name
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($sku_id) ? $edit_data->die_name : '';?>" name="die_name" placeholder="Enter Die Name" />
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-group m-form__group row">
                                    <label for="attach_program" class="form-label">
                                        Attach Program
                                    </label>
                                    <input class="form-control m-input" type="file" name="attach_program"/>
                                </div>
                            </div>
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
                                    <a href="<?=site_url();?>admin/things/connect/sku" class="btn btn-secondary">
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
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Part Name</th>
                        <th>SKU No.</th>
                        <th>Die Type</th>
                        <th>Die Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($sku_list !=''){
                            foreach ($sku_list as $key => $value) {
                    ?>
                    <tr>
                        <td><?=$value->part_name;?></td>
                        <td><?=$value->sku_no;?></td>
                        <td><?=$value->die_type;?></td>
                        <td><?=$value->die_name;?></td>
                        <td>
                            <a href="<?=site_url();?>admin/things/connect/sku?sku_id=<?=$value->sku_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <!-- <a href="<?=site_url();?>admin/global/question/tag/delete/<?=$value->sku_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a> -->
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
            {extend: 'excel', text: 'Export to Excel'}      //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>