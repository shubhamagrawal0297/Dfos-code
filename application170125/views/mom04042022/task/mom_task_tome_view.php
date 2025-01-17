<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
    .Pending{
        color:orange;
    }
    .Submitted{
        color:blue;
    }
    .Completed{
        color:green;
    }
</style>
<div class="m-content">

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        My Task
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            Question
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($mom_data) && $mom_data !=''){
                            foreach ($mom_data as $key => $value) {
                                $td_color_class = $value->task_status;
                    ?>
                    <tr>
                        <td>
                            <a href="<?=site_url();?>admin/mom/task/tome/insertview/<?=$value->mom_task_id;?>" class="<?=$td_color_class;?>"><?=$value->mom_task_question;?></a>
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

<script type="text/javascript">
    $('#html_table').dataTable({
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}      //'excel'
        ],
    });

    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            order: [],
            dom: 'lBfrtip',
            "scrollX": true,
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}      //'excel'
            ],
          });
    });
</script>