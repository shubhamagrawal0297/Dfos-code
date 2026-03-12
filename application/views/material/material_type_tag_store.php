<?php $this->load->view("layout/header");?>
<link href="<?php echo base_url(); ?>assets/css/toastr.min.css" rel="stylesheet">
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 

$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"stock_upload"));

$plant = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"plant");
$material_code = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"material_code");
$m_desc = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"m_desc");
$bun = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"bun");
$sloc = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sloc");
$unrestricted = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"unrestricted");
$in_quality_insp = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"in_quality_insp");
$blocked = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"blocked");
$m_type = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"m_type");
$m_group = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"m_group");
$created_on = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"created_on");
?>
<?php  $company_id =  $this->session->userdata('company_data') ['company_id'];  ?>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            <div class="form-group">
                <style type="text/css">
                    ul#menu li {
                        display:inline;
                    }
                </style>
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
                                            Data Bulk Upload
                                        </h3> 
                                    </div>
                                </div>
                                <br>
                                <p id="textId" style="font-size: 16px;text-align:right; display:none;color:darkblue;">
                                Data Inserted Successfully 
                                </p>
                            </div>
                            <?php if($this->session->flashdata('success_csv')){ ?>
                                <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                                    <?php echo $this->session->flashdata('success_csv'); ?>
                                </div> 
                            <?php } if($this->session->flashdata('error_csv')){ ?>
                                <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                                    <?php echo $this->session->flashdata('error_csv'); ?>
                                </div> 
                            <?php } ?>
                            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/data_upload/insert/excel" id="InsertReport" enctype="multipart/form-data">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <div class="m-portlet__body">
                                    <div class="col-12 row">
                                        <div class="col-md-5"> 
                                            <div class="form-group m-form__group row">
                                                <input class="form-control m-input" type="file" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" id="data_file" name="data_file" required="">
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <input type="hidden" name="record"  id="record"  value="<?php echo $record[0]->date; ?>">
                                            <input type="hidden" name="last_insertid" id="last_insertid" value="<?php echo $record[0]->id; ?>">
                                            <input type="hidden" name="last_created_on" id="last_created_on" value="<?php echo $record[0]->created_on; ?>">
                         
                                            <button type="submit" class="btn btn-primary record">Upload</button>&nbsp; 
                                        </div>
                                        <div class="col-3">
                                            <a class="btn btn-warring btn-log-view" onclick="get_log()" title="Log Report" ><i class="fa fa-folder-open-o"></i> Log Report</a>
                                        </div>
                                    </div>
                                    <br>
                                    <a style="margin-left:32px;" href="<?php echo base_url(); ?>sample_csv/material_update.xlsx" download="">Download sample file</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <?php if($plant->is_display): ?>
                            <th><?=$plant->columnName;?></th>
                        <?php endif;?>

                        <?php if($material_code->is_display): ?>
                            <th><?=$material_code->columnName;?></th>
                        <?php endif;?>

                        <?php if($m_desc->is_display): ?>
                            <th><?=$m_desc->columnName;?></th>
                        <?php endif;?>

                        <?php if($bun->is_display): ?>
                            <th><?=$bun->columnName;?></th>
                        <?php endif;?>

                        <?php if($sloc->is_display): ?>
                            <th><?=$sloc->columnName;?></th>
                        <?php endif;?>

                        <?php if($unrestricted->is_display): ?>
                            <th><?=$unrestricted->columnName;?></th>
                        <?php endif;?>

                        <?php if($in_quality_insp->is_display): ?>
                            <th><?=$in_quality_insp->columnName;?></th>
                        <?php endif;?>

                        <?php if($blocked->is_display): ?>
                            <th><?=$blocked->columnName;?></th>
                        <?php endif;?>

                        <?php if($intransit->is_display): ?>
                            <th><?=$intransit->columnName;?></th>
                        <?php endif;?>

                        <?php if($m_type->is_display): ?>
                            <th><?=$m_type->columnName;?></th>
                        <?php endif;?>

                        <?php if($m_group->is_display): ?>
                            <th><?=$m_group->columnName;?></th>
                        <?php endif;?>

                        <?php if($created_on->is_display): ?>
                            <th><?=$created_on->columnName;?></th>
                        <?php endif;?>
                     </tr>
                </thead>
                <tbody>
                    <?php 
                        if(isset($material_tag_lists) && $material_tag_lists !=''){
                            foreach ($material_tag_lists as $key => $value) { ?>
                    <tr>

                        <?php if($plant->is_display): ?>
                            <td> <?=$value->plnt; ?> </td>
                        <?php endif;?>

                        <?php if($material_code->is_display): ?>
                            <td> <?=$value->material; ?> </td>
                        <?php endif;?>

                        <?php if($m_desc->is_display): ?>
                            <td> <?=$value->material_description; ?> </td>
                        <?php endif;?>

                        <?php if($bun->is_display): ?>
                            <td> <?=$value->bun; ?> </td>
                        <?php endif;?>

                        <?php if($sloc->is_display): ?>
                            <td> <?=$value->sloc; ?>  </td>
                        <?php endif;?>

                        <?php if($unrestricted->is_display): ?>
                            <td><?=$value->total_unrestricted; ?></td>
                        <?php endif;?>

                        <?php if($in_quality_insp->is_display): ?>
                            <td><?=$value->total_in_quality; ?></td>
                        <?php endif;?>

                        <?php if($blocked->is_display): ?>
                            <td><?=$value->totalblocked; ?></td>
                        <?php endif;?>

                        <?php if($intransit->is_display): ?>
                             <td><?=$value->total_internal_intransit; ?></td>
                        <?php endif;?>

                        <?php if($m_type->is_display): ?>
                            <td> <?=$value->mtype; ?> </td>
                        <?php endif;?>

                        <?php if($m_group->is_display): ?>
                            <td><?=$value->material_group;?></td>
                        <?php endif;?>

                        <?php if($created_on->is_display): ?>
                            <td><?=$value->created_on;?></td>
                        <?php endif;?>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            
            <!--end: Datatable -->
        <!--  </form> -->
        </div>
            
    </div>
</div>

<div class="modal fade" id="machineMetadata" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <?=$dylabels->resource_label;?> Excel Import Log-Data
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="machine-metadata"></div>
      </div>
    </div>
  </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        scrollY: 600,
        scrollX: true,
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
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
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

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<?php if(isset($material_id) && $material_id !=''){ ?>
<script type="text/javascript">
    // var department_id_edit = "<?=$edit_data->department_id;?>";
    // var location_id = "<?=$edit_data->location_id;?>";
    var materialtype_id = "<?=$edit_data->materialtype_id;?>";
    // var subresource_id_edit = "<?=$edit_data->subresource_id;?>";
</script>
<?php } ?>

<script type="text/javascript">

    $('#materialTypeId').select2({
        placeholder:"Select Material Type"
    });
    $('#unit_sect').select2({
        placeholder:"Select Unit"
    });

</script> 

<script type="text/javascript">

    $('.record').on('click',function(e){

        e.preventDefault();
        var created_on = jQuery('input[name=last_created_on').val();
        var record_date = jQuery('input[name=record').val();

        var data_file = $('#data_file').prop('files')[0]; 
        var filename = data_file.name;
        var ext = data_file.type;
        
        var form_data = new FormData();                  
        form_data.append('data_file', data_file);
        var base_url = '<?php echo base_url(); ?>'

        // if(record_date){
                 
                var dt = new Date();
                year  = dt.getFullYear();
                month = (dt.getMonth() + 1).toString().padStart(2, "0");
                day   = dt.getDate().toString().padStart(2, "0");
                var actual_date = year + '-' + month + '-' + day;

                if(actual_date == record_date)
                {
            
                    var data_record = confirm("The last file was updated on "+created_on + ". Do you upload the data again on the same day ?");
                
                      if(data_record === true)
                      {
                          if(ext != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'){
                           alert("Please upload xlsx file .");
                          }
               
                          $.ajax({
                                url:base_url + 'admin/material/MaterialTagController/DataAddexcel',
                                method:"POST",
                                data: form_data,
                                contentType: false,
                                cache: false,
                                processData: false, 
                                    success:function(data)
                                    { 
                                       var resdata = JSON.parse(data);
                                       
                                       $("#textId").css('display','block');
                                       setTimeout(function(){
                                         location.reload();
                                       }, 600);
                                       
                                    }
                           });
                        }
                 }
        else{ 
            $.ajax({
                url:base_url + 'admin/material/MaterialTagController/DataAddexcel',
                method:"POST",
                data: form_data,
                contentType: false,
                cache: false,
                processData: false, 
                    success:function(data)
                    { 
                       var resdata = JSON.parse(data);
                       $("#textId").css('display','block');
                       setTimeout(function(){
                            location.reload();
                        }, 600);
                    }
              });
         }
          // }



       /* var fromDate = jQuery('input[name=fromDate_t').val();
        var toDate = jQuery('input[name=toDate_t]').val();
        var checksheet_id = $("#checksheetList option:selected").val();

        if(fromDate !='' && toDate !='' && checksheet_id !='')
        {
            $.ajax({
                type: 'GET',
                url: site_url+"admin/alarms/ai/AIController/alarmingCheckpointsNotoKFilter",
                data : {fromDate:fromDate,toDate:toDate,checksheet_id:checksheet_id},
                success: function (data)
                {
                    AlarmingCheckpointsChart(data);
                    $(".FilterDiv").html(jsonData.data_table);
                }
            });

            
        }
        else{
            alert("Please Select Date");
        }*/
    });

     function get_log(){
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/material/MaterialTagController/material_log_list',
            // data:{machine_id:machine_id},
            success:function(data){
                $(".machine-metadata").html(data);
                $('#machineMetadata').modal('toggle');
            }
        });
    };    
</script>