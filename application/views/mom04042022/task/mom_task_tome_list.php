<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<style type="text/css">
    .Pending{
        color: orange;
    }
    .Completed{
        color:green;
    }
    .Submmited{
        color:blue;
    }
    .moduleButton{
        margin-right: 10px;
        background: #f4f5f8;
        color: #000;
    }
    .moduleButtonActive{
        background: #5867dd;
        border-color: #5867dd;
        color: #fff;
    }
    .nav-link{
        border: 1px solid grey;
    }
</style>

<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        My Task MOM
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            
            <!-- <div class="row col-md-12">
                <?php 
                
                    $module_id = isset($_GET['module_id']) ? $_GET['module_id'] : 1;
                    
                    foreach ($module_list as $key => $value) {

                        $url = site_url()."admin/audit/tasktome/list?module_id=".$value->module_id;

                        if($value->module_type == "tags"){
                            $url = site_url()."admin/tags/task/list?module_id=".$value->module_id;
                        }
                        if($value->module_type == "mom"){
                            $url = site_url()."admin/mom/task/tome/list?module_id=".$value->module_id;
                        }
                ?>
                    <a href="<?=$url;?>" class="btn moduleButton <?=$module_id == $value->module_id ? 'moduleButtonActive' : '';?>" rel="<?=$value->module_id;?>" ><?=$value->module_name;?></a>
                <?php
                    }
                ?>
            </div><br> -->

            <div id="questionListFilter">
              <?php $this->load->view("layout/flash_messages"); ?>
                <div class="m-portlet__body">
                    <ul class="nav nav-pills nav-fill" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#m_tabs_5_1">
                                Today's Task
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#m_tabs_5_2">
                                All Task
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="m_tabs_5_1" role="tabpanel">
                            <div class="form-group">
                                <span class="btn btn-blueButton resetFilter">Reset</span>
                            </div>
                            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th title="Field #2">
                                            Subject
                                        </th>
                                        <th title="Field #2">
                                            MOM No
                                        </th>
                                        <th>
                                            Assigned by
                                        </th>
                                        <th>
                                            Task Status
                                        </th>
                                        <th title="Field #4">
                                            Date
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if(isset($mom_list) && $mom_list !=''){
                                            foreach ($mom_list as $key => $value) {

                                                $target_date = date("Y-m-d",strtotime($value->created_at));

                                                if($target_date == date("Y-m-d"))   {
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="<?=site_url();?>admin/mom/task/tome/view/<?=$value->mom_id;?>"><?=$value->mom_subject;?></a>
                                        </td>
                                        <td>
                                            <a href="<?=site_url();?>admin/mom/task/tome/view/<?=$value->mom_id;?>"><?=$value->mom_no;?></a>
                                        </td>
                                        <td>
                                            <?=$value->assigned_by;?>
                                        </td>
                                        <td>
                                            <strong class="<?=$value->mom_task_status;?>"><?=$value->mom_task_status;?></strong>
                                        </td>
                                        <td>
                                            <?=$value->mom_date;?>
                                        </td>
                                    </tr>
                                    <?php
                                                }
                                            }
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane" id="m_tabs_5_2" role="tabpanel">
                            <div class="form-group">
                                <span class="btn btn-blueButton resetFilter2">Reset</span>
                            </div>
                            <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th title="Field #2">
                                            Subject
                                        </th>
                                        <th title="Field #2">
                                            MOM No
                                        </th>
                                        <th>
                                            Assigned by
                                        </th>
                                        <th>
                                            Task Status
                                        </th>
                                        <th title="Field #4">
                                            Date
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if(isset($mom_list) && $mom_list !=''){
                                            foreach ($mom_list as $key => $value) {
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="<?=site_url();?>admin/mom/task/tome/view/<?=$value->mom_id;?>"><?=$value->mom_subject;?></a>
                                        </td>
                                        <td>
                                            <a href="<?=site_url();?>admin/mom/task/tome/view/<?=$value->mom_id;?>"><?=$value->mom_no;?></a>
                                        </td>
                                        <td>
                                            <?=$value->assigned_by;?>
                                        </td>
                                        <td>
                                            <strong class="<?=$value->mom_task_status;?>"><?=$value->mom_task_status;?></strong>
                                        </td>
                                        <td>
                                            <?=$value->mom_date;?>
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
            </div>
            <!--end: Datatable -->
        </div>
    </div>

</div>

	
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $(function () {
        $('#sample_1').dataTable({
            order: [],
        });
        $(document).on('click', '.resetFilter', function(){
            $('#sample_1').DataTable().destroy();

            $("#sample_1").DataTable({
                order: [],
              });
        });

        $('#sample_2').dataTable({
            order: [],
        });
        $(document).on('click', '.resetFilter2', function(){
            $('#sample_2').DataTable().destroy();

            $("#sample_2").DataTable({
                order: [],
              });
        });
    });


    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        /*$('#sample_1').dataTable({
            order: [],
        });
        $('#sample_2').dataTable({
            order: [],
        });*/
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
	$('#userlistNoti').select2({
		placeholder:"Select User"
    }); 
</script>
