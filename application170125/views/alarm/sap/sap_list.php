<?php 
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

$this->load->view("layout/header");
?>
<style type="text/css">
    .action_btn {
        display: initial !important;
        background: rgba(239,239,239) !important;
    }
    .action_btn > i{
        color: #74777b !important;
    }
    table.dataTable tbody th, table.dataTable tbody td{
        padding: 12px 10px !important;
    }
    .editIcon, .deleteIcon, .qrcodeBtn {
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    #sample_1 tbody td, #sample_2 tbody td {
        max-width: 400px;
        text-align: left;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        SAP
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body table-responsive">
             <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID No.</th>
                        <th>API Name</th>
                        <th>API URL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($sap_list)){
                            $i = 0;
                            foreach ($sap_list as $sap_key => $sap_row) {
                                $i++;
                    ?>
                    <tr>
                        <td><?=$i;?></td>
                        <td><?=$sap_row->sap_name;?></td>
                        <td><?=$sap_row->sap_url;?></td>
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