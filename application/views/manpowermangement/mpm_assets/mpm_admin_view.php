<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<style type="text/css">
    .btnreport{
        background-color: #1783BE !important;
        border-color: #1783BE !important;
        color: #fff !important;
    }
    .editIcon, .deleteIcon {
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .control_icons {
        background: rgba(239,239,239);
        padding: 10px 11px;
        border-radius: 7px;
    }
    .select2-dropdown {
        z-index:99999;
    }
    .btn-blueButton:hover{
        color:#FFF !important;
    }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title float-left">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <a href="<?=site_url('admin/mpm/assets/csv_upload');?>" class="btn" style="margin-top: 15px;">
                      <b>
                        <img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px">Shift Bulk Upload</b></a>
                </div>
                <div class="float-right">
                    <br>
                    <a class="btn btn-success" href="<?=site_url('admin/shift/list');?>">Add Shift</a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <div class="table-responsive">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th><?=$dylabels->resource_label;?></th>
                        <th>Sub Resource</th>
                        <th>Shift</th>
                        <th>Total Deployed Manpower</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(isset($locations) && $locations !=''){
                        foreach ($locations as $key => $row) {
                    ?>
                    <tr>
                        <td><?=(!empty($row->location_name) ? $row->location_name : "");?></td>
                        <td><?=(!empty($row->subresource_name) ? $row->subresource_name : "");?></td>
                        <td><?=(!empty($row->shift_name) ? $row->shift_name : "");?></td>
                        <td>
                            <?=(!empty($row->user_count) && $row->user_count > 0 ? $row->user_count : "0");?>
                        </td>
                        <td>
                        	<a href="<?=site_url();?>admin/mpm/assets/users/list?location_id=<?=$row->location_id;?>&shift_id=<?=$row->user_shift;?>" class="btn btn-blueButton" title="View History">View Details</a>
                        </td>
                       
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            </div>
            <!--end: Datatable -->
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
                }
            ]
        });
    });
</script>