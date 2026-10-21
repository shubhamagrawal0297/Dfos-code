<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$dylabels = $this->Sitefunction->getDynamicLables(); ?>
<table id="sample_2" class=" table-bordered display nowrap" style="width:100%;">
    <thead>
        <tr>
            <th>Controls</th>
            <th>Resource Id</th>
            <th><?=$dylabels->resource_label;?> Name</th>
            <th><?=$dylabels->resource_label;?> Qrcode</th>
            <th>Status</th>
            <th>IOT Compatibility</th>
            <th>Addition info</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($location_list){
                foreach ($location_list as $key => $value) {
                    $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift_dashboard_setting","resource_id",$value->location_id);
        ?>
        <tr>
            <td>
                <?php $update_plant_id = isset($location_list_menu) ? "" : $value->plant_id; ?>
                <a class="btn action_btn" href="<?=site_url();?>admin/location/list/<?=$update_plant_id;?>?location_id=<?=$value->location_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                <?php if($user_role !=5){ ?>
                <a class="btn action_btn" href="<?=site_url();?>admin/location/delete/<?=$value->location_id;?>?machine=2" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                <?php } ?>
                 <i class="fa fa-sitemap mapMachine control_icons ml-2" rel="<?=$value->location_id;?>" style="font-size: 20px;cursor: pointer;color: black;"></i>

                <!--<a class="btn action_btn" href="<?=site_url();?>admin/resource_allocation/list_map/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to Map Resource Allocation ?')"><i class="fa fa-tree" style="color: #000;"></i></a>-->
				
				<!-- Add By Ankit -->
				<?php 
					if($value->compatibility_status == 0){
							$style = "style='display: none !important;'"; 
					}else{
							$style = ""; 
					}	
				?>
				<!-- End Add By Ankit -->

				<!-- <a class="btn action_btn" href="<?=site_url();?>admin/shift/create/list/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to create Shift ?')" title="Shift"><i class="fa fa-clock-o" style="color: #000;"></i></a> -->
                <a <?php echo $style; ?> class="btn action_btn" href="javascript:void(0)" data-toggle="modal" data-target="#setting_modal_<?=$value->location_id;?>" title="Shift Dashboard Setting"><i class="fa fa-clock-o" style="color: #000;"></i></a>
				
				        <a <?php echo $style; ?> class="btn action_btn" href="<?=site_url();?>admin/resource_allocation/lists/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to create parameter to resource ?')"><i class="fa fa-tag" style="color: #000;"></i></a>
                <a class="btn action_btn" href="javascript:void(0)" data-toggle="modal" data-target="#dataTable_modal_<?=$value->location_id;?>" title="Meta data"><i class="fa fa-eye" style="color: #000;"></i></a>

                <div class="form-check mb-0" title="Enable On Change" style="display:inline;" >
                    <input class="form-check-input onChangeClick" data-id="<?=$value->location_id;?>" type="checkbox" value="1" id="flexCheckDefault_<?=$value->location_id;?>" <?=$value->on_change_status == '1' ? 'checked' : '';?> style="margin-left: 0;margin-top: 16px;" >
                    <label class="form-check-label" for="flexCheckDefault_<?=$value->location_id;?>"></label>
                </div>

                <div class="modal fade" id="dataTable_modal_<?=$value->location_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
                  <div class="modal-dialog modal-lg" style="max-width: 1200px !important;">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">
                         <?=$value->location_name;?> / Meta data
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">
                            &times;
                          </span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <table class="table dynmicTable table-responsive table-striped no-footer table-bordered" >
                          <thead>
                            <tr>
                              <th>Id</th>
                              <th>Name</th>
                              <th>Table Structure</th>
                              <th>Select Query</th>
                              <th>Get Data</th>
                              <th>Insert Query</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $i_row_count = 0;
                            $row_table = "plc_floattable_".$value->location_id;
                            $dashboard_table = "plc_floattable_".$value->location_id."_dashboard";
                            $boolean_dashboard_table = "plc_floattable_".$value->location_id."_boolean_dashboard";
                            $countbool_table = "plc_floattable_".$value->location_id."_countbool";
                            if($this->db->table_exists($row_table)){
                              $i_row_count++;
                              $create_log = $this->db->query('SHOW CREATE TABLE '.$row_table)->row_array();
                              $tableField = $this->SitefunctionIot->tableFieldList($row_table);
                              $selquery = '"';
                              $selquery .= "SELECT id, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') as created_at";
                              $getdata_query = "";
                              $insert_query = '"INSERT INTO '.$row_table." (";
                              $insert_value = " VALUE(";
                             
                              $u_count = 1;
                              foreach ($tableField as $fkey => $frow) {
                                // $tag_cit = substr($frow, 3);
                                // $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$tag_cit,"*",array("parameter_name"=>"TBD"));
                                // if($tagdata){
                                //   continue;
                                // }
                                if($u_count < count($tableField)){
                                  $insert_query .= $frow.', ';
                                  $getdata_query .= $frow.' : items.'.$frow.', <br />';
                                  $insert_value .= '\'"+msg.payload.'.$frow.'+"\', ';
                                }else{
                                  $insert_query .= $frow.')';
                                  $getdata_query .= $frow.' : items.'.$frow;
                                  $insert_value .= '\'"+msg.payload.'.$frow.'+"\');";';
                                }
                                if($frow != 'id' && $frow != 'created_at'){
                                  $selquery .= ", ".$frow;
                                }
                                $u_count++;
                              }
                              // $insert_query .= $insert_value;
                              $insert_data = (string) $insert_query.$insert_value;
                              $selquery .= " FROM ".$row_table.' WHERE  id > "+maxId+";';
                              $selquery .= '";';
                              ?>
                              <tr>
                                <td><?=$i_row_count;?></td>
                                <td style="white-space: normal !important;"><?=$row_table;?></td>
                                <td style="white-space: normal !important;">

                                  <button class="btn action_btn" onclick="functionToCopyText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_text')" title="Copy to clipboard" style="padding:0;border: none;"><i class="fa fa-copy"></i></button>&nbsp;
                                  <input type="checkbox" id="copy_text_new_<?=$value->location_id;?>_<?=$i_row_count;?>" name="copy_text_new_<?=$value->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_text')" value="1">
                                  <label for="copy_text_new_<?=$value->location_id;?>_<?=$i_row_count;?>">Show Query</label>
                                  &nbsp;<br/>
                                  <span style="display:none;" id="copy_text_<?=$value->location_id;?>_<?=$i_row_count;?>"><?=$create_log['Create Table'];?></span>
                                </td>
                                <td style="white-space: normal !important;">
                                  <button class="btn action_btn" onclick="functionToCopyText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_select')" title="Copy to clipboard" style="padding:0;border: none;"><i class="fa fa-copy"></i></button>
                                  <input type="checkbox" id="copy_select_new_<?=$value->location_id;?>_<?=$i_row_count;?>" name="copy_select_new_<?=$value->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_select')" value="1">
                                  <label for="copy_select_new_<?=$value->location_id;?>_<?=$i_row_count;?>">Show Query</label>
                                  &nbsp;<br/>
                                  <span style="display:none;" id="copy_select_<?=$value->location_id;?>_<?=$i_row_count;?>"><?=$selquery;?></span>
                                  
                                </td>
                                <td style="white-space: normal !important;">
                                  <button class="btn action_btn" onclick="functionToCopyText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_getdata')" title="Copy to clipboard" style="padding:0;border: none;"><i class="fa fa-copy"></i></button>
                                  <input type="checkbox" id="copy_getdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>" name="copy_getdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_getdata')" value="1">
                                  <label for="copy_getdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>">Show Query</label>
                                  &nbsp;<br/>
                                  <span style="display:none;" id="copy_getdata_<?=$value->location_id;?>_<?=$i_row_count;?>"><?=$getdata_query;?></span>
                                </td>
                                <td style="white-space: normal !important;">
                                  <button class="btn action_btn" onclick="functionToCopyText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_insertdata')" title="Copy to clipboard" style="padding:0;border: none;"><i class="fa fa-copy"></i></button>
                                  <input type="checkbox" id="copy_insertdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>" name="copy_insertdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_insertdata')" value="1">
                                  <label for="copy_insertdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>">Show Query</label>
                                  &nbsp;<br/>
                                  <span style="display:none;" id="copy_insertdata_<?=$value->location_id;?>_<?=$i_row_count;?>"><?=$insert_data;?></span>
                                  </td>
                              </tr>
                            <?php }
                              if($this->db->table_exists($dashboard_table)){
                                $i_row_count++;
                                // $create_log = $this->db->query('SHOW CREATE TABLE '.$dashboard_table)->row_array();
                                 ?>
                                <tr>
                                  <td><?=$i_row_count;?></td>
                                  <td style="white-space: normal !important;"><?=$dashboard_table;?></td>
                                  <td style="white-space: normal !important;">
                                  </td>
                                  <td style="white-space: normal !important;"></td>
                                  <td style="white-space: normal !important;"></td>
                                  <td style="white-space: normal !important;"></td>
                                </tr>
                              <?php }
                              if($this->db->table_exists($boolean_dashboard_table)){
                                $i_row_count++; 
                                // $create_log = $this->db->query('SHOW CREATE TABLE '.$boolean_dashboard_table)->row_array();
                                ?>
                                <tr>
                                  <td><?=$i_row_count;?></td>
                                  <td style="white-space: normal !important;"><?=$boolean_dashboard_table;?></td>
                                  <td style="white-space: normal !important;">
                                  </td>
                                  <td style="white-space: normal !important;"></td>
                                  <td style="white-space: normal !important;"></td>
                                  <td style="white-space: normal !important;"></td>
                                </tr>
                              <?php }
                              if($this->db->table_exists($countbool_table)){
                                $i_row_count++; 
                                // $create_log = $this->db->query('SHOW CREATE TABLE '.$countbool_table)->row_array();
                                ?>
                                <tr>
                                  <td><?=$i_row_count;?></td>
                                  <td style="white-space: normal !important;"><?=$countbool_table;?></td>
                                  <td style="white-space: normal !important;">
                                  </td>
                                  <td style="white-space: normal !important;"></td>
                                  <td style="white-space: normal !important;"></td>
                                  <td style="white-space: normal !important;"></td>
                                </tr>
                              <?php }
                            ?>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>   
                <div class="modal fade" id="setting_modal_<?=$value->location_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">
                         <?=$value->location_name;?> / Shift Dashboard Setting
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">
                            &times;
                          </span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/shiftDashboardSettingAdd');?>" method="post" >
                           <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                           <input type="hidden" name="id" value="<?=(!empty($shift_data) ? $shift_data->id : '');?>">
                          <input type="hidden" name="resource_id" value="<?=$value->location_id;?>">
                          <div class="form-group">
                            <label>Key Tag</label>
                            <select class="form-control m-input"  name="boolean_tag" style="border-radius: 0;" required >
                              <option value="">Select Key Tag</option>
                              <?php 
                              $booleanTagList = $this->DigitalTwinModel->getResourceWiseTagList($value->location_id);
                              if(!empty($booleanTagList)){
                                foreach ($booleanTagList as $bk => $bv) {?>
                                  <option value="<?=$bv->tag_id;?>" <?=(!empty($shift_data) && $shift_data->key_tag == $bv->tag_id ? 'selected' : '');?> ><?=$bv->tag_type;?></option>
                                <?php }
                              }
                              ?>
                            </select>
                          </div>
                          <div class="form-group">
                            <label>Value Tag</label>
                            <select class="form-control m-input" name="value_tag" style="border-radius: 0;" required >
                              <option value="">Select Value Tag</option>
                              <?php 
                              $counterTagList = $this->DigitalTwinModel->getResourceWiseTagList($value->location_id,"counter");
                              if(!empty($counterTagList)){
                                foreach ($counterTagList as $ck => $cv) {?>
                                  <option value="<?=$cv->tag_id;?>" <?=(!empty($shift_data) && $shift_data->value_tag == $cv->tag_id ? 'selected' : '');?> ><?=$cv->tag_type;?></option>
                                <?php }
                              }
                              ?>
                            </select>
                          </div>
                          <div class="form-group">
                            <input type="submit" name="Submit" value="<?=(!empty($shift_data) ? 'Update' : 'Add');?>" class="btn btn-success" >
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>     
                
            </td>
            <td><?=$value->location_id;?></td>
            <td><?=$value->location_name;?></td>
            <td>
                <?php if($value->resource_qrcode) { ?>
                <a href="<?=site_url().QR_CODE_PATH."resources/".$value->resource_qrcode;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url().QR_CODE_PATH."resources/".$value->resource_qrcode;?>" width="30"></a>
                <?php } ?>
            </td>
            <td>
              <input data-switch="true" class="resource_status make-switch" rel="<?=$value->location_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?=$value->location_status ? "checked" : "";?> data-on-color="brand" >
            </td>
            <td>
              <div style="display:inline-flex;">
              <input data-switch="true" class="location_compatibility make-switch" rel="<?=$value->location_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->compatibility_status) && $value->compatibility_status == 1){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
              <br>
                <?php 
                    if($value->compatibility_status == 0){
                        // echo $table_name = ''; 
                    }else if($value->compatibility_status == 1){
                        // echo $table_name = $value->plc_table_name; 
                    } 
                ?> 
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=site_url('admin/mould/add');?>/<?=$value->location_id;?>" class="btn btn-blueButton" target="_blank" rel="noopener noreferrer" style="margin-bottom: 4px;" >Add Matrix</a>
              </div>
            </td>
            <td>
                <a class="btn btn-success" href="<?=site_url();?>admin/location/additionalinfo/add?location_id=<?=$value->location_id;?>" style="text-decoration: none;color: white;">Add/Edit Info</a>
                </div>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<!-- Model -->
  <div class="modal fade" id="map-machinemodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
          <h5 class="modal-title">
            Map Machine
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">
              &times;
            </span>
          </button>
        </div>
        <div class="modal-body">
          <div class="machine-mapassigndiv">
            
          </div>
        </div>
          </div>
      </div>
  </div>
<!-- end  -->
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_2').on('switchChange.bootstrapSwitch', '.location_compatibility', function(e, state) {
        
        var status = e.target.checked;
        var location_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/settings/infra/infraSettings/LocationController/locationCompatibilityChange',
            data:{status:status,location_id:location_id,'csrf_token':csrf_token},   
            success:function(data){
              console.log(data);
              // location.reload();
              window.location.href = site_url+'admin/digital/twin?machine=2';
            }
        });
    });
    $('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        "drawCallback": function( settings ) {
            $(".location_compatibility").bootstrapSwitch();
            $(".resource_status").bootstrapSwitch();
        },
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            },
            {
                bSortable: false,
                aTargets: [ -2 ]
            },
            {
                bSortable: false,
                aTargets: [ -3 ]
            }
        ]
    });
</script>
<script type="text/javascript">
  $("#sample_2").on("click", ".mapMachine", function(){
    var machine_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/settings/infra/infraSettings/LocationController/machineMapView',
        data:{machine_id:machine_id},   
        success:function(data){
          $(".machine-mapassigndiv").html(data);
            $('#map-machinemodel').modal('toggle');
        }
    });
  });
  $('.onChangeClick').change(function(){
        var onchange_statu = "";
        var location_id = $(this).data('id');
        if(this.checked) {
            var onchange_statu = "1";
        }else{
            var onchange_statu = "0";
        }
        $.ajax({
            url : site_url+"admin/settings/digital_twin/DigitaltwinController/updateLocationOnChangeStatus",
            type : 'GET',
            data : {location_id:location_id,onchange_statu:onchange_statu},
            cache: false,
            timeout: 20000,
            success : function(response) { 

            },
            error : function(request,error){
                $("#loading_ajax").hide();
                return;
            }
        });
    });
</script>
<script type="text/javascript">
    $('#sample_2').on('switchChange.bootstrapSwitch', '.resource_status', function(e, state) {
        var status = e.target.checked;
        var location_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/settings/infra/infraSettings/LocationController/locationStatusChange',
            data:{status:status,id:location_id,'csrf_token':csrf_token},   
            success:function(data){
                // location.reload();
                window.location.href = site_url+'admin/digital/twin?machine=2';
            }
        });
    }); 
</script>