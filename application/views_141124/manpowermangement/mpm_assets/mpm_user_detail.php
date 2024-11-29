<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$this->load->model('MpmModel');
$dylabels = $this->Sitefunction->getDynamicLables();

$module_group_id = $this->session->userdata("is_user_logged_in")['module_group_id'];
?>
<?php $this->load->view("layout/header");?>
<style>
    .AuditView{
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
    }
    .AuditView > p{
        font-size: 13px;
    }
    .BoxDiv{
        background-color: #75CB80;
        height: 100%;
        padding: 5px;
    }
    .BoxDiv a{
        text-decoration:none;
    } 
    .BoxTextName {
        height: 60px;
        font-size: 16px;
        color: white;
        padding: 2px;
    }
    .BoxTextCount h1{
        color: white;
        font-weight: bold;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="AuditView" style="border-radius: 0;text-align: center;">
                <strong style="text-align: center;font-size: 15px;">User View</strong>
            </div>

            <div class="AuditView" style="border-radius: 0;text-align: center;">
                <div class="row">
                <?php
                    $color_array = array("#75CB80","#F7A667","#53A5D3","#C369B1","#53A5D3","#75CB80","#C369B1","#53A5D3","#C369B1","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1");
                    $array_arg = array("table"=>"modules","fieldname"=>"module_group_id","id"=>$module_group_id);
                    $module_list = $this->CommonConnectionModel->getIdWiseDataArrayConditions($array_arg);
                    $module_display = array("audit","tags","mom","question_audit");
                    foreach ($module_list as $key => $value) {

                        $module_type = $value->module_type;
                        $module_id = $value->module_id;

                        if(in_array($module_type,$module_display)){

                            $array_arg = array("module_id"=>$module_id,"user_role"=>$user_role,"user_id"=>$user_detail->user_id);

                            $audits = array();

                            if($module_type == "audit"){
                                $audits = $this->MpmUserReportModel->getAuditsFromAssets($array_arg);
                            }

                            if($module_type == "tags"){
                                $audits = $this->MpmUserReportModel->getGeneratedTagsFromAssets($array_arg);
                            }

                            if($module_type == "mom"){
                                $audits = $this->MpmUserReportModel->getGeneratedMeetingsFromAssets($array_arg);
                            }

                            if($module_type == "question_audit"){
                                $audits = $this->MpmUserReportModel->getQuestionAuditsFromAssets($array_arg);
                            }
                            ?>
                            <div class="col-md-2 mb-3" style="padding-left: 5px;padding-right: 5px;">
                                <div class="BoxDiv" style="background-color: <?=$color_array[$key];?>">
                                    <a href="<?=site_url();?>admin/mpm/assets/users/report?user_id=<?=$user_detail->user_id;?>&module_type=<?=$value->module_type;?>&module_id=<?=$value->module_id?>">
                                        <div class="BoxText mt-2">
                                            <div class="BoxTextName">
                                                <strong><?=$value->module_name;?></strong>
                                            </div>
                                            <div class="BoxTextCount mt-3">
                                                <h1><?=count($audits);?></h1>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        <?php
                        }
                    }
                ?>
                </div>
            </div>

            <div class="AuditView">
                <div class="AuditData row">
                    <style type="text/css">
                        .tasktable th{
                            font-weight: bold;
                        }
                        .table th, .table td{
                            border:0px;
                        }
                    </style>

                    <div class="col-md-12">

                        <div class="m-form__heading">
                            <a href="<?=site_url();?>admin/mpm/assets/users/list" class="btn btn-default mb-3">Back</a>
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                                Basic info
                            </h3>
                            <hr>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                            <table class="table tasktable">
                                <tbody>
                                    <tr>
                                        <th>Name</th>
                                        <td><?=$user_detail->firstname;?> <?=$user_detail->lastname;?></td>
                                    </tr>
                                    <tr>
                                        <th>Employee Id</th>
                                        <td><?=$user_detail->employee_id;?></td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td><?=$user_detail->email;?></td>
                                    </tr>
                                    <tr>
                                        <th>User Photo</th>
                                        <td>
                                            <?php if($user_detail->user_avatar) { ?>
                                            <div class="imageviewlargepopup"><img style="border: 1px solid black;" src="<?=site_url();?>uploads/profile_pic/<?=$user_detail->user_avatar;?>" width="100" height="100"></div>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table tasktable">
                                    <tbody>
                                        <tr>
                                            <th><?=$dylabels->area_label;?></th>
                                            <td><?=$user_detail->department_name;?></td>
                                        </tr>
                                        <tr>
                                            <th><?=$dylabels->resource_label;?></th>
                                            <td><?=$user_detail->location_name;?></td>
                                        </tr>
                                        <tr>
                                            <th>User Type</th>
                                            <td><?=$user_detail->user_type;?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php /*<div class="AuditView">
                <style type="text/css">
                    .btnreport{
                        background-color: #1783BE;
                        border-color: #1783BE;
                    }
                </style>
                <div class="AuditData row">
                    <div class="col-md-12">
                        <?php
                        $module_group_id = $this->session->userdata("is_user_logged_in")['module_group_id'];
                        $array_arg = array("table"=>"modules","fieldname"=>"module_group_id","id"=>$module_group_id);
                        $module_list = $this->CommonConnectionModel->getIdWiseDataArrayConditions($array_arg);
                        $module_type_list = array();
                        foreach ($module_list as $key => $value) {
                            $module_type_list[] = $value->module_type;
                        }
                        ?>
                        <?php if(in_array("audit", $module_type_list)){?>
                        <a href="<?=site_url();?>admin/mpm/assets/users/report?user_id=<?=$user_detail->user_id;?>&module_type=audit" class="btn btn-success btnreport mt-3 mr-3">Audit</a>
                        <?php } ?>

                        <?php if(in_array("tags", $module_type_list)){?>
                        <a href="<?=site_url();?>admin/mpm/assets/users/report?user_id=<?=$user_detail->user_id;?>&module_type=tags" class="btn btn-success btnreport mt-3 mr-3">Generated Tags</a>
                        <?php } ?>

                        <?php if(in_array("mom", $module_type_list)){?>
                        <a href="<?=site_url();?>admin/mpm/assets/users/report?user_id=<?=$user_detail->user_id;?>&module_type=mom" class="btn btn-success btnreport mt-3 mr-3">Minutes of meeting</a>
                        <?php } ?>

                        <?php if(in_array("question_audit", $module_type_list)){?>
                        <a href="<?=site_url();?>admin/mpm/assets/users/report?user_id=<?=$user_detail->user_id;?>&module_type=question_audit" class="btn btn-success btnreport mt-3 mr-3">Checkpoint Audits</a>
                        <?php } ?>
                    </div>
                </div>
            </div>*/?>

            <div class="AuditView">
                <!--begin: Datatable -->
                <!-- <div class="AuditData row"> -->
                    <div id="TableData">
                        <div class="form-group">
                            <span class="btn btn-blueButton resetFilter">Reset</span>
                        </div>
                        <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                            <thead>
                                <tr>
                                    <th>
                                        Name
                                    </th><?php
                                foreach ($dates as $key => $value) {?>
                                    <th><?=$value;?></th><?php
                                }?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    for ($i=0; $i < 3; $i++) {?>
                                        <tr>
                                            <td><?= ($i == 0) ? 'Department' : (($i == 1) ? 'Location' : 'Shift');?></td><?php
                                        foreach ($dates as $key => $value) {
                                            $parameterArray = array("company_id"=>$company_id, "plant_id"=>$PLANT_ID, "module_id"=>$module_id, "date"=>$value, "user_id"=>$user_detail->user_id);
                                            $traceability = $this->MpmModel->traceabilityUserFilterData($parameterArray);
                                            
                                            if($i == 0):
                                                if($traceability):
                                                    $department = $this->Sitefunction->getIdWiseData("departments","department_id",$traceability->department_id);?>
                                                    <td><?=$department->department_name;?></td><?php
                                                else:?>
                                                    <td></td><?php
                                                endif;
                                            endif;

                                            if($i == 1):
                                                if($traceability):
                                                    $location = $this->Sitefunction->getIdWiseData("locations","location_id",$traceability->location_id);?>
                                                    <td><?=$location->location_name;?></td><?php
                                                else:?>
                                                    <td></td><?php
                                                endif;
                                            endif;

                                            if($i == 2):
                                                if($traceability):?>
                                                    <?php $shift = $this->Sitefunction->getIdWiseData("shifts","shift_id",$traceability->user_shift);?>
                                                    <td><?=$shift->shift_name;?></td><?php
                                                else:?>
                                                    <td></td><?php
                                                endif;
                                            endif;

                                        }?>        
                                        </tr>
                                        <?php
                                    }
                                    
                                ?>
                            </tbody>
                        </table>
                    </div>
                <!-- </div> -->
                <!--end: Datatable -->
            </div>
            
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
        "paging": true,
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
            "paging": true,
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
        });
    });
</script>