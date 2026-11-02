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
                                Create Performance Schedule
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="que_tag_form" method="post" action="<?=site_url();?>admin/computervision/ThingsConnectController/dashboardThingsConnectScheduleStore">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($schedule_id)) { ?>
                        <input type="hidden" name="schedule_id" value="<?=$schedule_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-6 mb-2">
                                <label for="die_type" class="form-label">
                                    Select Resource
                                </label>
                                <select class="form-control m-input" name="resource_id" id="resource_id">
                                    <?php if(!empty($location_list)) : ?>
                                        <?php foreach ($location_list as $key => $l_row)  : ?>
                                            <option value="<?=($l_row->location_id);?>" <?=(isset($schedule_id) && $edit_data->resource_id == $l_row->location_id ? 'selected' : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
                                        <?php endforeach;?>
                                    <?php endif; ?>
                                </select>        
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="die_type" class="form-label">
                                    Select Part
                                </label>
                                <select class="form-control m-input" name="part_name" id="part_name">
                                    <?php if(!empty($sku_list)) : ?>
                                        <?php foreach ($sku_list as $skey => $s_row)  : ?>
                                            <option value="<?=($s_row->part_name);?>" <?=(isset($schedule_id) && $edit_data->part_name == $s_row->part_name ? 'selected' : '');?> ><?=($s_row->part_name);?></option>
                                        <?php endforeach;?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-group m-form__group row">
                                    <label for="die_type" class="form-label">
                                        Start Date
                                    </label>
                                    <input class="form-control m-input" type="date" value="<?=isset($schedule_id) ? $edit_data->start_date : '';?>" name="start_date" placeholder="Enter Start Date" />
                                </div>        
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-group m-form__group row">
                                    <label for="die_name" class="form-label">
                                        End Date
                                    </label>
                                    <input class="form-control m-input" type="date" value="<?=isset($schedule_id) ? $edit_data->end_date : '';?>" name="end_date" placeholder="Enter End Date" />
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
                                    <a href="<?=site_url();?>admin/things/connect/schedule" class="btn btn-secondary">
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
                        <th>Resource</th>
                        <th>Part Name.</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    if($schedule_list !=''){
                        foreach ($schedule_list as $key => $value) {
                            $locationdata = $this->Sitefunction->getIdWiseData("locations","location_id",$value->resource_id);
                            $resource_name = $locationdata ? $locationdata->location_name : "";
                    ?>
                    <tr>
                        <td><?=$resource_name;?></td>
                        <td><?=$value->part_name;?></td>
                        <td><?=$value->start_date;?></td>
                        <td><?=$value->end_date;?></td>
                        <td>
                            <a href="<?=site_url();?>admin/things/connect/schedule?schedule_id=<?=$value->schedule_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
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