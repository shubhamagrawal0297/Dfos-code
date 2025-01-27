<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
    .editIcon, .deleteIcon, .qrcodeBtn{
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .action_btn{
        display: initial !important;
        background: rgba(239,239,239) !important;
    }
    .action_btn:hover{
        text-decoration: none;
    }
    #sample_1 tbody td {
        max-width: 400px;
        white-space: nowrap;
    }
</style>
<div class="m-content">
    <div class="mb-2" style="text-align: right;"> 
        <a href="<?=site_url();?>admin/alarm/flow/create" class="btn btn-primary">Create alarm flow</a>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th style="width: 20%;">Controls</th>
                        <th>Mapping</th>
                        <th>Alarm Name</th>
                        <th>Parameter</th>
                        <th>Parameter Type</th>
                        <th><?=$dylabels->resource_label;?></th>
                        <th>Users</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($alarm_list){
                            foreach ($alarm_list as $key => $value) {
                    ?>
                    <tr>
                        <td style="width: 20%;">
                            <a class="btn action_btn" href="<?=site_url();?>admin/alarm/flow/create?alarm_id=<?=$value->alarm_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
                            <a class="btn action_btn" href="<?=site_url();?>admin/alarm/delete/<?=$value->alarm_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
                        </td>
                        <td style="text-align: center;">
                            <?php
                                if($value->parameter_type == 'boolean'){ ?>
                                    <a href="<?=site_url();?>admin/booleanList/<?=$value->parameter_id;?>"><i class="fa fa-exchange" style="color:#000"></i></a>
                                <?php }else if($value->parameter_type == 'counter') { ?>
                                    <a href="<?=site_url();?>admin/counterList/<?=$value->parameter_id;?>" ><i class="fa fa-calculator" style="color:#000"></i></a>
                            <?php }else if($value->parameter_type == 'analog'){ ?>
                                    <a href="<?=site_url();?>admin/temperatureList/<?=$value->parameter_id;?>"><i class="fa fa-clock-o" style="color:#000"></i></a>
                            <?php } ?>
                        </td>
                        <td><?=$value->alarm_name;?></td>
                        <td><?=$value->parameter_name;?></td>
                        <td><?=strtoupper($value->parameter_type);?></td>
                        <td><?=$value->resource_name;?></td>
                        <td><?=$value->user_name;?></td>
                        <td><?=$value->created_at;?></td>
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
<style type="text/css">
    #sample_1 tbody td {
        max-width: 400px;
        white-space: nowrap;
    }
</style>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        "drawCallback": function( settings ) {
            $(".checksheet_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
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
            "drawCallback": function( settings ) {
                $(".checksheet_status_change").bootstrapSwitch();
            },
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ 0 ]
                }
            ]
        });
    });
</script>