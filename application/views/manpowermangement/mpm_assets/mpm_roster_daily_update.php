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
                                Bulk Shift Update
                            </h3>
                        </div>
                    </div>
                </div>

                <?php if($this->session->flashdata('success_csv')) { ?>
                    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
                    </div> 
                <?php  } ?>

                <?php if($this->session->flashdata('error_csv')){  ?>
                    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
                    </div> 
                <?php } ?>

                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mpm/shiftUpdate/csv/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <div class="m-portlet__body">
                            
                        <div class="col-12 row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Attendance Date<span id="alert">*</span></label>
                                    <input class="form-control form-control-inline date-picker" type="text" id="attendance_date" name="attendance_date" placeholder="Date" required="required" value="<?=date("m/d/Y");?>" />
                                  </div>
                           </div>
                            <div class="form-group m-form__group col-md-9">
                                <input class="form-control m-input" type="file" accept=".csv" value="" name="mpm_shift_update_csv_file" placeholder="Upload Shift Update File" required="" style="margin-bottom:10px;">
                                <a  href="<?=site_url();?>sample_csv/user_attendance_sample.csv" download>Download sample file</a>
                            </div>
                            <div class="col-3">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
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
                        <th>Total Planned ManPower</th>
                        <th>Total Available ManPower</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(isset($locations) && $locations !=''){
                        foreach ($locations as $key => $row) {
                            // $usershift = $this->Sitefunction->getIdWiseData("shifts","shift_id",$row->user_shift);
                            // $shift_name = !empty($usershift) ? $usershift->shift_name : "";
                    ?>
                    <tr>
                        <td><?=(!empty($row->location_name) ? $row->location_name : "");?></td>
                        <td><?=(!empty($row->subresource_name) ? $row->subresource_name : "");?></td>
                        <td>
                            <?=(!empty($row->shift_name) ? $row->shift_name : "");?>      
                           <!--  <?=(!empty($shift_name) ? $shift_name : "");?>  -->       
                        </td>
                        <td>
                            <?=(!empty($row->user_count) && $row->user_count > 0 ? $row->user_count : "0");?>
                        </td>
                        <td>
                            <?=(!empty($row->user_attendance_count) && $row->user_attendance_count > 0 ? $row->user_attendance_count : "0");?>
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