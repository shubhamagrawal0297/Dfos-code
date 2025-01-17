<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
    #sample_1 tbody td{
        vertical-align: top !important;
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
                        Man Power Quick Update
                    </h3>
                </div>
            </div>
        </div>
        <?php //echo "<pre>"; print_r($shift_list); ?>
        <div class="m-portlet__body">
           <!--  <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div> -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <?php if(!empty($shift_list)) : ?>
                            <?php foreach ($shift_list as $key => $row) : ?>
                                <th><?=(!empty($row->shift_name) ? $row->shift_name : "");?></th>
                            <?php endforeach;?>
                        <?php endif;?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <?php if(!empty($shift_list)) : ?>
                            <?php foreach ($shift_list as $key => $row) : ?>
                                <td>
                                    <table>
                                    <?php if(!empty($row->mpm_assets_list)) {
                                        foreach ($row->mpm_assets_list as $dkey => $d_row) { ?>
                                            <tr>
                                                <td style="vertical-align: top;"><?=$d_row->firstname?> <?=$d_row->lastname?></td>
                                            </tr>
                                        <?php }
                                    }?>
                                    </table>
                                </td>
                            <?php endforeach;?>
                        <?php endif;?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        // buttons: [
        //     {extend: 'excel', text: 'Export to Excel'}  //'excel'
        // ],
         bSortable: false,
        // aoColumnDefs: [
        //     {
        //         bSortable: false,
        //         aTargets: [ -1 ]
        //     }
        // ]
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

