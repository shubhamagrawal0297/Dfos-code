<style type="text/css">
  th.head_tbl{
    color: #fff;
    background-color: #212529;
    border-color: #32383e;
  }
  table.tbldynamic th.head_tbl {
      /*max-width: 200px !important; */
      width: 200px !important;
      white-space: nowrap;
  }
</style>
<div class="m-portlet__body table-responsive">
    <table class="table table-striped table-bordered tbldynamic" >
      <tbody>
        <?php 
        $i_row_count = 0;
        $row_table = "plc_floattable_".$machine_data->location_id;

        $modbus_data = "var data = msg.payload;msg.payload = {";
        $other_data = "var data = msg.payload;msg.payload = {";
        $insert_local = '"insert into plc_floattable_'.$machine_data->location_id.'(';
        $insert_local_val = "";
        $insert_max = "select max(id) as max_id from plc_floattable_".$machine_data->location_id.";";
        $max_id_get = "var data = msg.payload; var msglist0 = []; data.forEach((item)=>{ msglist0.push({payload: { max_id: item.max_id }}); }) return [msglist0];";
        $delete_local_data = 'var maxId=0; if(msg.payload.max_id==null) maxId=0; else maxId=msg.payload.max_id; msg.topic = "delete from plc_floattable_'.$machine_data->location_id.' where id < "+maxId+";" return msg;';

        $dashboard_table = "plc_floattable_".$machine_data->location_id."_dashboard";
        $boolean_dashboard_table = "plc_floattable_".$machine_data->location_id."_boolean_dashboard";
        $countbool_table = "plc_floattable_".$machine_data->location_id."_countbool";
        if($this->db->table_exists($row_table)){
          $i_row_count++;
          $create_log = $this->db->query('SHOW CREATE TABLE '.$row_table)->row_array();
          $tableField = $this->SitefunctionIot->tableFieldList($row_table);
          $selquery = '"';
          $selquery .= "SELECT id, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') as created_at";
          $getdata_query = "";
          $insert_query = '"INSERT INTO '.$row_table." (";
          $insert_value = " VALUE(";


          // $u_count = 1;
          $last_active_row = "";
          $row_count = count($tableField);
          for ($i = 1; $i <= $row_count ; $i++) { 
              $last_row = $tableField[sizeof($tableField) - $i];
              if($last_row != 'id' && $last_row != 'created_at'){
                $tag_cit = substr($last_row, 3);
                $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$tag_cit,"*",array("deleted_at"=>"0000-00-00 00:00:00","is_disable_flow"=>"0"),"","","","row");
                // $tagdata = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tag_cit);
                if(!empty($tagdata)){
                  $last_active_row = $last_row;
                  break;
                }
              }else{
                $last_active_row = $last_row;
                break;
              }
          }
          $u = 0;
          // echo "<pre>";print_r($tableField);
          foreach ($tableField as $fkey => $frow) {
            if($frow != 'id' && $frow != 'created_at'){
              $tag_cit = substr($frow, 3);
              $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$tag_cit,"*",array("deleted_at"=>"0000-00-00 00:00:00","is_disable_flow"=>"0"),"","","","row");
              if(!empty($tagdata)){
                $modbus_data .= $frow.': data['.$u.'],';
                $other_data .= $frow.': data.'.$frow.',';
                if($tagdata->data_type == 'int' || $tagdata->data_type == 'float') {
                  $insert_local_val .= '"+msg.payload.'.$frow.'+",';
                }else{
                  $insert_local_val .= '\'"+msg.payload.'.$frow.'+"\',';
                }
                $insert_local .= $frow.',';
                $u++;
              }else{
                continue;
              }
              // $tagdata = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tag_cit);
              
            }
            if($last_active_row != $frow){
                $insert_query .= $frow.', ';
                $getdata_query .= $frow.' : items.'.$frow.', <br />';
                if($tagdata->data_type == 'int' || $tagdata->data_type == 'float') {
                  if($frow == 'created_at'){
                    $insert_value .= '\'"+msg.payload.'.$frow.'+"\', ';
                  }else{                    
                    $insert_value .= '"+msg.payload.'.$frow.'+",';
                  }
                    // echo $insert_value;
                }else{
                  if($frow == 'id'){
                    $insert_value .= '"+msg.payload.'.$frow.'+",';
                  }else{
                    $insert_value .= '\'"+msg.payload.'.$frow.'+"\', ';
                  }
                }
            }else{
              $insert_query .= $frow.')';
              $getdata_query .= $frow.' : items.'.$frow;
              if($tagdata->data_type == 'int' || $tagdata->data_type == 'float') {
                if($frow == 'created_at'){
                  $insert_value .= '\'"+msg.payload.'.$frow.'+"\');";';
                }else{
                  $insert_value .= '"+msg.payload.'.$frow.'+");";';
                }
              }else{
                if($frow == 'id'){
                  $insert_value .= '"+msg.payload.'.$frow.'+");";';
                }else{
                  $insert_value .= '\'"+msg.payload.'.$frow.'+"\');";';
                }
              }
            }
            if($frow != 'id' && $frow != 'created_at'){
              $selquery .= ", ".$frow;
            }
          }
          $modbus_data = rtrim($modbus_data, ",");
          $other_data = rtrim($other_data, ",");
          $insert_local = rtrim($insert_local, ",");
          $insert_local_val = rtrim($insert_local_val, ",");
          $modbus_data .= "} return msg;";
          $other_data .= "} return msg;";
          $insert_local .= ') values ('.$insert_local_val.');";';
          $insert_data = (string) $insert_query.$insert_value;
          $selquery .= " FROM ".$row_table.' WHERE  id > "+maxId+";';
          $selquery .= '";';
          }
          ?>
          <tr>
            <th class="">Sr No.</th>
            <th class="">Table Name</th>
            <?php if($this->db->table_exists($row_table)) : ?>
              <th style="white-space: normal !important;" colspan="4"><?=$row_table;?></th>
            <?php endif; ?>
            <?php if($this->db->table_exists($dashboard_table)) : ?>
              <th style="white-space: normal !important;" colspan="4"><?=$dashboard_table;?></th>
            <?php endif; ?>
            <?php  if($this->db->table_exists($boolean_dashboard_table)) :  ?>
              <th style="white-space: normal !important;" colspan="4"><?=$boolean_dashboard_table;?></th>
            <?php endif; ?>
            <?php if($this->db->table_exists($countbool_table)) : ?>
              <th style="white-space: normal !important;" colspan="4"><?=$countbool_table;?></th>
            <?php endif; ?>
            <th>Copy</th>
          </tr>
          <tr>
            <td class="">1</td>
            <td class="">Table Structure</td>
            <td style="white-space: normal !important;" colspan="4" >
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="copy_text_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_text_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_text')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="copy_text_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_text_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_text')" value="1"> -->
              <label for="copy_text_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="copy_text_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$create_log['Create Table'];?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_text')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button>&nbsp;</td>
          </tr>
          <tr>
            <td class="">2</td>
            <td class="">Insert to Local</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="insert_local_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="insert_local_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'insert_local')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="insert_local_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="insert_local_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'insert_local')" value="1"> -->
              <label for="insert_local_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="insert_local_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$insert_local;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'insert_local')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr> 
          <tr>
            <td class="">3</td>
            <td class="">Cloud MaxID</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="insert_max_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="insert_max_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'insert_max')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="insert_max_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="insert_max_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'insert_max')" value="1"> -->
              <label for="insert_max_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="insert_max_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$insert_max;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'insert_max')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr>        
          <tr>
            <td class="">4</td>
            <td class="">SelectQuery_LocalData</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="copy_select_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_select_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_select')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="copy_select_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_select_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_select')" value="1"> -->
              <label for="copy_select_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="copy_select_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$selquery;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_select')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr>
          <tr>
            <td class="">5</td>
            <td class="">getDataFromLocal</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="copy_getdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_getdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_getdata')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="copy_getdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_getdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_getdata')" value="1"> -->
              <label for="copy_getdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="copy_getdata_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$getdata_query;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_getdata')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr>
          <tr>
            <td class="">6</td>
            <td class="">Insert To Cloud</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="copy_insertdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_insertdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_insertdata')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="copy_insertdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_insertdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_insertdata')" value="1"> -->
              <label for="copy_insertdata_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="copy_insertdata_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$insert_data;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_insertdata')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr>       
          <tr>
            <td class="">7</td>
            <td class="">Modbus Data</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="copy_modbus_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_modbus_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_modbus_data')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="copy_modbus_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_modbus_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_modbus_data')" value="1"> -->
              <label for="copy_modbus_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="copy_modbus_data_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$modbus_data;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_modbus_data')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr>       
          <tr>
            <td class="">8</td>
            <td class="">Other Data</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="copy_other_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_other_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_other_data')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="copy_other_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="copy_other_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_other_data')" value="1"> -->
              <label for="copy_other_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="copy_other_data_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$other_data;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'copy_other_data')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr>
          <tr>
            <td class="">9</td>
            <td class="">Get Max Id.</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="max_id_get_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="max_id_get_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'max_id_get')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="max_id_get_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="max_id_get_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'max_id_get')" value="1"> -->
              <label for="max_id_get_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="max_id_get_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$max_id_get;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'max_id_get')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr>       
          <tr>
            <td class="">10</td>
            <td class="">Delete Local Data</td>
            <td style="white-space: normal !important;" colspan="4">
              <span class="m-switch m-switch--outline m-switch--warning">
                  <label>
                      <input type="checkbox" id="delete_local_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="delete_local_data_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'delete_local_data')" value="1">
                      <span></span>
                  </label>
              </span>
              <!-- <input type="checkbox" id="delete_local_data_new_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" name="delete_local_data_<?=$machine_data->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'delete_local_data')" value="1"> -->
              <label for="delete_local_data_<?=$machine_data->location_id;?>_<?=$i_row_count;?>">Show Query</label>
              &nbsp;<br/>
              <span style="display:none;" id="delete_local_data_<?=$machine_data->location_id;?>_<?=$i_row_count;?>"><?=$delete_local_data;?></span>
            </td>
            <td><button class="btn action_btn copyBtn" onclick="functionToCopyText(this,<?=$machine_data->location_id;?>,<?=$i_row_count;?>,'delete_local_data')" title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg" /></button></td>
          </tr>       
      </tbody>
    </table>
</div>

<script type="text/javascript">
  function functionToCopyText(current,rc_id,id_id,query_type = "") {

    var copytextId = "#"+query_type+"_"+rc_id+"_"+id_id;
    var copy_value = $(copytextId).text();
    // console.log(copy_value);

    var $temp = $('<input id="test">');
    $("body").append($temp);
    const input = document.getElementById('test');
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copy_value);
    $temp.remove();
    Swal.fire("Copy to clipboard!", "", "success");

  }
  function functionToShowText(checkboxOjb,rc_id,id_curr,id_type = ''){
    var copytextId = "#"+id_type+"_"+rc_id+"_"+id_curr;
    if(checkboxOjb.checked) {
      $(copytextId).show();
    }else{
      $(copytextId).hide();
    }
  }
</script>