<?php   
        $this->load->database();
  $servername = $this->db->hostname;
  $username = $this->db->username;
  $password = $this->db->password;
  $db = $this->db->database; 

// Create connection
$conn = new mysqli($servername, $username, $password, $db);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

?> 


<?php define("IMAGES_UPLOAD_DISPLAY_PATH", "uploads/"); ?>
<?php define("SITE_URL", site_url()); ?>
<?php define("ASSET_RESOURCE", base_url()); ?>

<?php define("SITE_URL_NEW", "https://dfos.co/app/"); ?>
<?php
if (!function_exists('dfos_upload_file_name')) {
    function dfos_upload_file_name($value)
    {
        $name = basename(str_replace('\\', '/', (string) $value));
        if ($name === '' || $name === '.' || $name === '..') {
            return '';
        }
        return $name;
    }
}
if (!function_exists('dfos_report_query')) {
    function dfos_report_query($conn, $sql, array $params)
    {
        $statement = $conn->prepare($sql);
        if ($statement === false) {
            return false;
        }
        if ($params !== array()) {
            dfos_report_bind($statement, $params);
        }
        if ($statement->execute() === false) {
            return false;
        }
        return $statement->get_result();
    }
}
if (!function_exists('dfos_report_bind')) {
    function dfos_report_bind($statement, array $params)
    {
        $types = str_repeat('s', count($params));
        $values = array();
        foreach ($params as $value) {
            $values[] = (string) $value;
        }
        $refs = array($types);
        foreach ($values as $index => $value) {
            $refs[] = &$values[$index];
        }
        call_user_func_array(array($statement, 'bind_param'), $refs);
    }
}
?> 

<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
    .AuditView{
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
    }
    .AuditView > p{
        font-size: 13px;
    }
    .form-control1 {
/*    display: block;*/
/*    width: 100%;*/
    padding: 0.65rem 1.25rem;
    font-size: 1rem;
    line-height: 1.25;
    color: #495057;
    background-color: #fff;
    background-image: none;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    transition: border-color ease-in-out 0.15s, box-shadow ease-in-out 0.15s;
}
</style>
<script type="text/javascript" src="<?=ASSET_RESOURCE;?>assets/externaljscss/datatable/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="<?=ASSET_RESOURCE;?>assets/externaljscss/moment.min.js"></script>
<!-- End making Pagination and Proxy date Edit/Show :changes by vipin@14Apr2023 --> 




<?php

$main_form_audit_id = $_GET['audit_id']; 

//$main_form_audit_id = $data['main_form_audit_id'];
$main_audit_data = "SELECT `fa`.`fvf_main_audit_id`, `fa`.`fvf_main_form_id`, `fa`.`created_at`, `fvf`.`fvf_main_form_name`, `fa`.`user_id`, `fvf`.`view_score_form`, `fa`.`area_id`, `fvf`.`control_number`, `fa`.`resource_id`, `fa`.`subresource_id`, `fa`.`form_unique_number` FROM (`form_via_form_main_audits` `fa`, `form_via_form_main_audits`) JOIN `form_via_form_main_forms` `fvf` ON `fa`.`fvf_main_form_id` = `fvf`.`fvf_main_form_id` WHERE `fa`.`fvf_main_audit_id` = ? AND `fa`.`deleted_at` = '0000-00-00 00:00:00' GROUP BY `fa`.`fvf_main_audit_id`";


$main_audit = dfos_report_query($conn, $main_audit_data, array($main_form_audit_id)); 


$main_audit_result = array();
if ($main_audit->num_rows > 0) {
     foreach($main_audit as $row) {

      $main_audit_result['fvf_main_audit_id'] = $row['fvf_main_audit_id'];
      $main_audit_result['fvf_main_form_id'] = $row['fvf_main_form_id'];
      $main_audit_result['created_at'] = $row['created_at'];
      $main_audit_result['fvf_main_form_name'] = $row['fvf_main_form_name'];
      $main_audit_result['fvf_main_form_name'] = $row['fvf_main_form_name']; 
      $main_audit_result['user_id'] = $row['user_id'];
      $main_audit_result['view_score_form'] = $row['view_score_form'];
      $main_audit_result['area_id'] = $row['area_id']; 
      $main_audit_result['control_number'] = $row['control_number'];
      $main_audit_result['resource_id'] = $row['resource_id'];
      $main_audit_result['subresource_id'] = $row['subresource_id'];
      $main_audit_result['form_unique_number'] = $row['form_unique_number']; 
      

      $user_data = "SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type,mobile_number FROM users WHERE user_id = ?";
      $userdata = dfos_report_query($conn, $user_data, array($main_audit_result['user_id'])); 
      foreach ($userdata as $user_detail) {
           $main_audit_result['audited_by'] = $user_detail['name'] ? $user_detail['name'] : "";  
      }
  }
}








$closure_form_id = 0;
$closure_form_data = "SELECT nc_form_id FROM form_via_form_main_forms WHERE fvf_main_form_id = ?";
$closure_audit = dfos_report_query($conn, $closure_form_data, array($main_audit_result['fvf_main_form_id']));
if ($closure_audit->num_rows > 0) { 
  foreach($closure_audit as $row) {
        $closure_form_id = $row['nc_form_id'];
    
    }
}


$closure_audit_detail = "SELECT `fa`.`fvf_main_audit_id`, `fa`.`fvf_main_form_id`, `fa`.`created_at`, `fvf`.`fvf_main_form_name`, `fa`.`user_id`, `fvf`.`view_score_form`, `fa`.`area_id`, `fvf`.`control_number`, `fa`.`resource_id`, `fa`.`subresource_id`, `fa`.`form_unique_number` FROM (`form_via_form_main_audits` `fa`, `form_via_form_main_audits`) JOIN `form_via_form_main_forms` `fvf` ON `fa`.`fvf_main_form_id` = `fvf`.`fvf_main_form_id` WHERE `fa`.`fvf_main_form_id` = ? AND `fa`.`deleted_at` = '0000-00-00 00:00:00' GROUP BY `fa`.`fvf_main_form_id`";

$closureAudit = dfos_report_query($conn, $closure_audit_detail, array($closure_form_id));

$closure_audit_result = array();
if ($closureAudit->num_rows > 0) {
     foreach($closureAudit as $row) {

      $closure_audit_result['fvf_main_audit_id'] = $row['fvf_main_audit_id'];
      $closure_audit_result['fvf_main_form_id'] = $row['fvf_main_form_id'];
      $closure_audit_result['created_at'] = $row['created_at'];
      $closure_audit_result['fvf_main_form_name'] = $row['fvf_main_form_name'];
      $closure_audit_result['fvf_main_form_name'] = $row['fvf_main_form_name']; 
      $closure_audit_result['user_id'] = $row['user_id'];
      $closure_audit_result['view_score_form'] = $row['view_score_form'];
      $closure_audit_result['area_id'] = $row['area_id']; 
      $closure_audit_result['control_number'] = $row['control_number'];
      $closure_audit_result['resource_id'] = $row['resource_id'];
      $closure_audit_result['subresource_id'] = $row['subresource_id'];
      $closure_audit_result['form_unique_number'] = $row['form_unique_number']; 
      

      $user_data = "SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type,mobile_number FROM users WHERE user_id = ?";
      $userdata = dfos_report_query($conn, $user_data, array($closure_audit_result['user_id'])); 
      foreach ($userdata as $user_detail) {
           $closure_audit_result['audited_by'] = $user_detail['name'] ? $user_detail['name'] : "";  
      }
  }
}







$closure_section_data = "SELECT `fvf_section_id`, `fvf_section_name` FROM `form_via_form_main_audit_answers` WHERE `fvf_main_audit_id` = ? GROUP BY `fvf_section_id`";

$closureSectionData = dfos_report_query($conn, $closure_section_data, array($closure_audit_result['fvf_main_audit_id']));
$closureSectionData_result = array();

if ($closureSectionData->num_rows > 0) { 
     foreach($closureSectionData as $row) {
          $closureSectionData_result['fvf_section_id'] = $row['fvf_section_id'];
          $closureSectionData_result['fvf_section_name'] = $row['fvf_section_name']; 
        }
    }



//echo "<pre>"; print_r($main_audit_result); die;
$section_data = "SELECT `fvf_section_id`, `fvf_section_name` FROM `form_via_form_main_audit_answers` WHERE `fvf_main_audit_id` = ? GROUP BY `fvf_section_id`";

$sectiondata = dfos_report_query($conn, $section_data, array($main_form_audit_id));
$sectiondata_result = array();







if ($sectiondata->num_rows > 0) { 
     foreach($sectiondata as $row) {
          $sectiondata_result['fvf_section_id'] = $row['fvf_section_id'];
          $sectiondata_result['fvf_section_name'] = $row['fvf_section_name']; 
        }
    }

//echo "<pre>"; print_r($sectiondata_result); die;  


$subaudits = "SELECT `fa`.`fvf_sub_audit_id`, `fa`.`fvf_sub_form_id`, `fa`.`created_at`, `fvf`.`fvf_sub_form_name`, CONCAT(`ur`.`firstname`,' ',`ur`.`lastname`) as audited_by                    
FROM (`form_via_form_sub_audits` `fa`, `form_via_form_sub_audits`)
JOIN `form_via_form_sub_forms` `fvf` ON `fa`.`fvf_sub_form_id` = `fvf`.`fvf_sub_form_id`
JOIN `users` `ur` ON `fa`.`user_id` = `ur`.`user_id`
WHERE `fa`.`fvf_main_audit_id` = ?
AND `fa`.`deleted_at` = '0000-00-00 00:00:00'
GROUP BY `fa`.`fvf_sub_audit_id`
ORDER BY `fa`.`created_at` ASC";

$sub_audits = dfos_report_query($conn, $subaudits, array($main_form_audit_id));
$sub_audits_result = array();

if ($sub_audits->num_rows > 0) {

     foreach($sub_audits as $row) {
          $sub_audits_result['fvf_sub_audit_id'] = $row['fvf_sub_audit_id'];
          $sub_audits_result['fvf_sub_form_id'] = $row['fvf_sub_form_id'];
          $sub_audits_result['created_at'] = $row['created_at'];
          $sub_audits_result['fvf_sub_form_name'] = $row['fvf_sub_form_name'];
          $sub_audits_result['audited_by'] = $row['audited_by']; 
        }
    }
//echo "<pre>"; print_r($sub_audits_result); die;  

$secondary_auditsdata = "SELECT `fa`.`fvf_main_audit_id`, `fa`.`fvf_main_form_id`, `fa`.`created_at`, `fvf`.`fvf_main_form_name`, CONCAT(`ur`.`firstname`, ' ' , `ur`.`lastname`) audited_by
FROM (`form_via_form_main_audits` `fa`, `form_via_form_main_audits`)
JOIN `form_via_form_main_forms` `fvf` ON `fa`.`fvf_main_form_id` = `fvf`.`fvf_main_form_id`
JOIN `users` `ur` ON `fa`.`user_id` = `ur`.`user_id`
WHERE `fa`.`linked_mainaudit_id` = ?
AND `fa`.`deleted_at` = '0000-00-00 00:00:00'
GROUP BY `fa`.`fvf_main_audit_id`
ORDER BY `fa`.`created_at` ASC";





$secondary_audits = dfos_report_query($conn, $secondary_auditsdata, array($main_form_audit_id));
$secondary_audits_result = array();

if ($secondary_audits->num_rows > 0) {

     foreach($secondary_audits as $row) {
          $secondary_audits_result['fvf_main_audit_id'] = $row['fvf_main_audit_id'];
          $secondary_audits_result['fvf_main_form_id'] = $row['fvf_main_form_id'];
          $secondary_audits_result['created_at'] = $row['created_at'];
          $secondary_audits_result['fvf_main_form_name'] = $row['fvf_main_form_name'];
          $secondary_audits_result['audited_by'] = $row['audited_by']; 
        

        }
    }
//echo "<pre>"; print_r($secondary_audits_result); die;
$infradata = "SELECT `fa`.`fvf_main_audit_id`, `fa`.`fvf_main_form_id`, `fa`.`created_at`, `fvf`.`fvf_main_form_name`, `fa`.`user_id`, `fvf`.`view_score_form`, `fa`.`area_id`, `fvf`.`control_number`, `fa`.`resource_id`, `fa`.`subresource_id`, `fa`.`form_unique_number` FROM (`form_via_form_main_audits` `fa`, `form_via_form_main_audits`) JOIN `form_via_form_main_forms` `fvf` ON `fa`.`fvf_main_form_id` = `fvf`.`fvf_main_form_id` WHERE `fa`.`fvf_main_audit_id` = ? AND `fa`.`deleted_at` = '0000-00-00 00:00:00' GROUP BY `fa`.`fvf_main_audit_id`";




$infra_data = dfos_report_query($conn, $infradata, array($main_form_audit_id));
$infra_data_result = array();

if ($infra_data->num_rows > 0) {

     foreach($infra_data as $row) {
          $infra_data_result['fvf_main_audit_id'] = $row['fvf_main_audit_id'];
          $infra_data_result['fvf_main_form_id'] = $row['fvf_main_form_id'];
          $infra_data_result['created_at'] = $row['created_at'];
          $infra_data_result['fvf_main_form_name'] = $row['fvf_main_form_name'];
          $infra_data_result['user_id'] = $row['user_id']; 
          $infra_data_result['view_score_form'] = $row['view_score_form']; 
          $infra_data_result['area_id'] = $row['area_id']; 
          $infra_data_result['control_number'] = $row['control_number'];
          $infra_data_result['resource_id'] = $row['resource_id']; 
          $infra_data_result['subresource_id'] = $row['subresource_id']; 
          $infra_data_result['form_unique_number'] = $row['form_unique_number']; 
        }
    }

//$conn->close();
?>



















<style type="text/css">
  .AuditView{
    background: white;
      padding: 16px;
      border-radius: 14px;
      margin-bottom: 15px;
  }
  .AuditView > p{
    font-size: 13px;
  }
  .lableName{
    font-size: 14px;
      color: #1589C2;
  }
  .audit-img{
    border: 1px solid #000;
      padding: 2px;
      margin-bottom: 5px;
      width: 100px;
      height: 75px;
  }
  #sample_1 tbody td{
    word-wrap: break-word;
  }
</style>
<div class="m-content">
  <div class="row">
    <div class="col-md-12">
      <div class="AuditView" style="border-radius: 0;text-align: center;">
        <strong style="text-align: center;font-size: 15px;">Test Tyre Tracking Audit Report View 2.0</strong>
        <a href="<?=htmlspecialchars((string) ($_SERVER['HTTP_REFERER'] ?? ''), ENT_QUOTES, 'UTF-8')?>" style="float: right;margin-top: -7px;" class="btn btn-secondary mb-2 ml-0">BACK</a>
      </div>
      <div class="AuditView">
        <div class="AuditData row">
          <div class="col-md-12">
            <style type="text/css">
              .borderremove {
                border-left: 0 !important;
                border-right: 0  !important;
              }
              .questiontd{
                background: green;
                color: white;
              }
            </style>
            <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
              <thead>
                <tr>
                  <th><?=htmlspecialchars((string) $main_audit_result['fvf_main_form_name'], ENT_QUOTES, 'UTF-8')." (Main Form)";?></th>
                  <th>Area : <?=htmlspecialchars((string) ($area_name ?? ''), ENT_QUOTES, 'UTF-8');?></th>
                  <th><?=htmlspecialchars((string) $main_audit_result['audited_by'], ENT_QUOTES, 'UTF-8');?></th>
                  <th><?=htmlspecialchars(date("d/m/Y h:i A",strtotime($main_audit_result['created_at'])), ENT_QUOTES, 'UTF-8');?></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="questiontd">Question</th>
                  <th class="questiontd">Answer</th>
                  <th class="questiontd">Answer Image</th>
                  <th colspan="1" class="questiontd">Remark</th>
                </tr>
                
                  <tr>
                    <td class="borderremove"></td>
                    <td class="borderremove"><strong><?=htmlspecialchars((string) $sectiondata_result['fvf_section_name'], ENT_QUOTES, 'UTF-8');?></strong></td>
                    <td class="borderremove"></td>
                    <td class="borderremove"></td>
                  </tr>
                  <?php
                    
                    $array_sect = array("fvf_main_audit_id"=>$main_form_audit_id,"fvf_section_id"=>$sectiondata_result['fvf_section_id']);

                    $newdata = "SELECT * from form_via_form_main_audit_answers where fvf_main_audit_id = ? AND fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE deleted_at = '0000-00-00 00:00:00') AND fvf_section_id = ?";

                    $questions_answer = dfos_report_query($conn, $newdata, array($array_sect['fvf_main_audit_id'], $array_sect['fvf_section_id']));
                    
                    foreach ($questions_answer as $keyQ => $value_q):
                       
                     
                       $qnewdata = "SELECT fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3 from form_via_form_main_fields where fvf_main_field_id = ?";
                      
                       $question_data = dfos_report_query($conn, $qnewdata, array($value_q['fvf_main_field_id']));
                    
                      if($value_q['fvf_main_field_type'] == 'Attachment'){
                        $attach_name = basename(dfos_upload_file_name($value_q['answer']));
                        $attach_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answertype_attachment/".$attach_name;
                        $value_q['answer'] = ($attach_name !== '' && file_exists($attach_url)) ?  SITE_URL.$attach_url : "";
                      }
                      if($value_q['fvf_main_field_type'] == 'MultipleImage'){
                        $images = explode(',', $value_q['answer']);
                        foreach ($images as $value_v) {
                          $image_name = basename(dfos_upload_file_name($value_v));
                          $attach_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$image_name;
                          $a_url = ($image_name !== '' && file_exists($attach_url)) ?  SITE_URL.$attach_url : "";
                          if(!empty($a_url)){
                            $attach_urls[] = $a_url;
                          }
                        }
                        $value_q['answer'] = implode(',', $attach_urls);
                      }

                      $answer_imgar = array();
                      if($value_q['answer_image']):
                        $images_ans = explode(',', $value_q['answer_image']);
                        foreach ($images_ans as $valueans_img) {
                          $image_name = basename(dfos_upload_file_name($valueans_img));
                          $attach_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$image_name;
                          $a_url = ($image_name !== '' && file_exists($attach_url)) ?  site_url().$attach_url : "";
                          if(!empty($a_url)){
                            $answer_imgar[] = $a_url;
                          }
                        }
                      endif;
                  ?>
                    <tr>
                      <td><strong><?=htmlspecialchars((string) $value_q['fvf_main_field_name'], ENT_QUOTES, 'UTF-8');?></strong></td>
                      <?php if(in_array($value_q['fvf_main_field_type'],['MultipleImage'])):
                        $urls = explode(',',$value_q['answer']);
                        foreach($urls as $imgurl):
                          $safeImgUrl = htmlspecialchars((string) $imgurl, ENT_QUOTES, 'UTF-8');
                          echo "<td>
                          <img src=\"".$safeImgUrl."\" class='audit-img'>
                          <a href=\"".$safeImgUrl."\" target='_blank' rel='noopener noreferrer'>".$safeImgUrl."</a>
                          </td>";
                        endforeach;
                      ?>
                      <?php else:?>
                        <td><?=htmlspecialchars((string) $value_q['answer'], ENT_QUOTES, 'UTF-8');?></td>
                      <?php endif;?>
                      <td>
                        <?php if(!empty($answer_imgar)):
                          foreach($answer_imgar as $ansimg):
                         ?>
              
                           
                           <img src="<?=htmlspecialchars((string) $ansimg, ENT_QUOTES, 'UTF-8');?>" class="audit-img">
                          </strong>
                          <a href="<?=htmlspecialchars((string) $ansimg, ENT_QUOTES, 'UTF-8');?>" target="_blank" rel="noopener noreferrer"><?=htmlspecialchars((string) $ansimg, ENT_QUOTES, 'UTF-8');?></a>
                        <?php endforeach; endif; ?>
                      </td>
                      <td><?=htmlspecialchars((string) $value_q['answer_remark'], ENT_QUOTES, 'UTF-8');?></td>
                    </tr>
                  <?php
                    endforeach;
                  ?>
                
                <?php

                  foreach ($sub_audits as $key => $value) {
                ?>
                  <tr style="background: #10ABD7 !important;color:white">
                    <th class="borderremove"><?=htmlspecialchars((string) $value['fvf_sub_form_name'], ENT_QUOTES, 'UTF-8');?></th>
                    <th class="borderremove"></th>
                    <th class="borderremove"></th>
                    <th class="borderremove"></th>
                    <th class="borderremove"></th>
                    <th><?=htmlspecialchars((string) $value['audited_by'], ENT_QUOTES, 'UTF-8');?></th>
                    <th class="borderremove"></th>
                    <th ><?=htmlspecialchars(date("d/m/Y h:i A",strtotime($value['created_at'])), ENT_QUOTES, 'UTF-8');?></th>
                  </tr>

                  <tr>
                    <th class="questiontd">Question</th>
                    <th class="questiontd"></th>
                    <th class="questiontd"></th>
                    <th class="questiontd"></th>
                    <th class="questiontd">Answer</th>
                    <th class="questiontd"></th>
                    <th class="questiontd">Answer Image</th>
                    <th class="questiontd">Remark</th>
                  </tr>
                    
                <?php 
                   



                   $sql_subformdata = "SELECT fvf_sub_ans_id,fvf_sub_field_id,fvf_sub_field_name,fvf_sub_field_type,answer,answer_image,answer_remark,is_nc_marked,nc_remark,(SELECT fvf_sub_field_info FROM form_via_form_sub_fields WHERE fvf_sub_field_id = `form_via_form_sub_audit_answers`.`fvf_sub_field_id`) as question_info FROM form_via_form_sub_audit_answers where fvf_sub_audit_id = ?";
        
                  $sub_formdata = dfos_report_query($conn, $sql_subformdata, array($value['fvf_sub_audit_id']));
                  foreach ($sub_formdata as $keyQ => $value_q){
                ?>
                  <tr>
                    <td><strong><?=htmlspecialchars((string) $value_q['fvf_sub_field_name'], ENT_QUOTES, 'UTF-8');?></strong></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><?=htmlspecialchars((string) $value_q['answer'], ENT_QUOTES, 'UTF-8');?></td>
                    <td></td>
                    <td>
                      <?php if($value_q['answer_image']){ ?>
                        <img src="<?php echo SITE_URL; ?>/uploads/form_via_form/answer_images/<?=htmlspecialchars((string) $value_q['answer_image'], ENT_QUOTES, 'UTF-8');?>" class="audit-img">
                        <a href="<?php echo SITE_URL; ?>/uploads/form_via_form/answer_images/<?=htmlspecialchars((string) $value_q['answer_image'], ENT_QUOTES, 'UTF-8');?>" target="_blank" rel="noopener noreferrer">"<?php echo SITE_URL; ?>/uploads/form_via_form/answer_images/"<?=htmlspecialchars((string) $value_q['answer_image'], ENT_QUOTES, 'UTF-8');?></a>
                        </strong>
                      <?php } ?>
                    </td>
                    <td><?=htmlspecialchars((string) $value_q['answer_remark'], ENT_QUOTES, 'UTF-8');?></td>
                  </tr>
                <?php
                    }
                  }
                ?>

                





                <?php 
                foreach ($secondary_audits as $key_a => $value_a) { ?>
                  <tr style="background: #6290b7 !important;color:white">
                    <th class="borderremove"><?=htmlspecialchars((string) $value_a['fvf_main_form_name'], ENT_QUOTES, 'UTF-8')." (Secondary Form)";?></th>
                    <th class="borderremove">Area :</th>
                    <th><?=htmlspecialchars((string) $value_a['audited_by'], ENT_QUOTES, 'UTF-8');?></th>
                    <th colspan="1"><?=htmlspecialchars(date("d/m/Y h:i A",strtotime($value_a['created_at'])), ENT_QUOTES, 'UTF-8');?></th>
                  </tr>
                  <?php

                  $sql_secondary_sectiondata = "SELECT fvf_section_id,fvf_section_name FROM form_via_form_main_audit_answers where fvf_main_audit_id = ? GROUP BY fvf_section_id";
                  $secondary_sectiondata = dfos_report_query($conn, $sql_secondary_sectiondata, array($value_a['fvf_main_audit_id']));

                  

                  foreach ($secondary_sectiondata as $key_s => $value_s) { ?>
                  <tr>
                    <td class="borderremove"></td>
                    <td class="borderremove"><strong><?=htmlspecialchars((string) $value_s['fvf_section_name'], ENT_QUOTES, 'UTF-8');?></strong></td>
                    <td class="borderremove"></td>
                    <td class="borderremove"></td>
                    <td class="borderremove"></td>
                    <td class="borderremove"></td>
                  </tr>

                  <?php
                    
                    // $sql_question_answer = "SELECT * from form_via_form_main_audit_answers where fvf_main_audit_id =".$value_a['fvf_main_audit_id']." AND fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE deleted_at = '0000-00-00 00:00:00') AND fvf_section_id = ".$value_s['fvf_section_id'];
                    
                    $sql_question_answer = "SELECT group_concat(answer SEPARATOR '----') as answer,group_concat(answer_image SEPARATOR '----') as answer_image,fvf_main_field_id,fvf_main_field_name,fvf_main_field_type from form_via_form_main_audit_answers where fvf_main_audit_id = ? AND fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE deleted_at = '0000-00-00 00:00:00') AND fvf_section_id = ? group by fvf_main_field_id";

                    $questions_answer = dfos_report_query($conn, $sql_question_answer, array($value_a['fvf_main_audit_id'], $value_s['fvf_section_id']));

                    
                  
                    foreach ($questions_answer as $keyQ => $value_q):

                    
                      $quesdata = "SELECT fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3 from form_via_form_main_fields where fvf_main_field_id = ?";
                      $question_data = dfos_report_query($conn, $quesdata, array($value_q['fvf_main_field_id']));  
                      
                     
                      $answer_imgar = array();
                      if($value_q['answer_image']):
                        $images_ans = explode(',', $value_q['answer_image']);
                        foreach ($images_ans as $valueans_img) {
                          $image_name = basename(dfos_upload_file_name($valueans_img));
                          $attach_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$image_name;
                          $a_url = ($image_name !== '' && file_exists($attach_url)) ?  site_url().$attach_url : "";
                          if(!empty($a_url)){
                            $answer_imgar[] = $a_url;
                          }
                        }
                      endif;
                  ?>

                  
                    <tr>
                      <td><strong><?=htmlspecialchars((string) $value_q['fvf_main_field_name'], ENT_QUOTES, 'UTF-8');?></strong></td>
                      <?php if(in_array($value_q['fvf_main_field_type'],['MultipleImage'])):
                        $answer = explode('----', $value_q['answer']);
                        foreach ($answer as $key => $value1) { 
                          $urls = explode(',',$value1);
                          $site_url_answer_images = SITE_URL_NEW."uploads/form_via_form/answer_images/";
                          foreach($urls as $imgurl):
                            $safeImgUrl = htmlspecialchars((string) ($site_url_answer_images.$imgurl), ENT_QUOTES, 'UTF-8');
                            echo "<td>
                            <a href=\"".$safeImgUrl."\" target='_blank' rel='noopener noreferrer'>
                            <img src=\"".$safeImgUrl."\" class='audit-img'>
                            </a>
                            </td>";
                          endforeach;
                        }
                      ?>
                      <?php else:
                        $answer = explode('----', $value_q['answer']);
                        $total_c[] = count($answer);
                        foreach ($answer as $key => $value1) { ?>
                          
                        <td><?=htmlspecialchars((string) $value1, ENT_QUOTES, 'UTF-8');?></td>
                        <?php } endif; ?>
                    
                      <td>
                        <?php if(!empty($answer_imgar)):
                          foreach($answer_imgar as $ansimg):
                         ?>
                           <img src="<?=htmlspecialchars((string) $ansimg, ENT_QUOTES, 'UTF-8');?>" class='audit-img'>
                          </strong>
                          <a href="<?=htmlspecialchars((string) $ansimg, ENT_QUOTES, 'UTF-8');?>" target="_blank" rel="noopener noreferrer"><?=htmlspecialchars((string) $ansimg, ENT_QUOTES, 'UTF-8');?></a>
                        <?php endforeach; endif; ?>
                      </td>
                      <td><?=htmlspecialchars((string) $value_q['answer_remark'], ENT_QUOTES, 'UTF-8');?></td>
                    </tr>
                   
                   <?php if(in_array($value_q['fvf_main_field_type'],['MultipleImage'])){ ?>
                         
                         <tr>
                           <td  class="questiontd" style="background:#66A9E8;"></td>
                           <td  class="questiontd" style="background:#66A9E8;"></td>
                           <td  class="questiontd" style="background:#66A9E8;"></td>
                           <td  class="questiontd" style="background:#66A9E8;"></td>
                         </tr>

                   <?php } ?>
                  <?php
                    endforeach;
                  ?>

                <?php } } ?>





                



               
               <thead>
                <tr>
                  <th class="borderremove"><?=htmlspecialchars((string) $closure_audit_result['fvf_main_form_name'], ENT_QUOTES, 'UTF-8')." (Closure Form)";?></th>
                  <th>Area : <?=htmlspecialchars((string) ($area_name ?? ''), ENT_QUOTES, 'UTF-8');?></th>
                  <th><?=htmlspecialchars((string) $closure_audit_result['audited_by'], ENT_QUOTES, 'UTF-8');?></th>
                  <th colspan="1"><?=htmlspecialchars(date("d/m/Y h:i A",strtotime($closure_audit_result['created_at'])), ENT_QUOTES, 'UTF-8');?></th>
                </tr>
              </thead>

                 <tr>
                  <th class="questiontd">Question</th>
                  <th class="questiontd">Answer</th>
                  <th class="questiontd"></th>
                  <th colspan="1" class="questiontd">Remark</th>
                </tr>
                
                  <tr>
                    <td class="borderremove"></td>
                    <td class="borderremove"><strong><?=htmlspecialchars((string) $closureSectionData_result['fvf_section_name'], ENT_QUOTES, 'UTF-8');?></strong></td>
                    <td class="borderremove"></td>
                    <td class="borderremove"></td>
                  </tr>
                  <?php
                    



                    $array_sect_closure = array("fvf_main_audit_id"=>$closure_audit_result['fvf_main_audit_id'],"fvf_section_id"=>$closureSectionData_result['fvf_section_id']);
                    
                

 
                    
                    $mainaudit_id = $_GET['audit_id'];
                    $query_for_secondary_audit = "SELECT fvf_main_audit_id FROM `form_via_form_main_audits` WHERE `linked_mainaudit_id` = ?";
                    $secondary_audid_ids = dfos_report_query($conn, $query_for_secondary_audit, array($mainaudit_id));

                    foreach ($secondary_audid_ids as $key => $value) {
                        $secondary_audit_id = $value['fvf_main_audit_id'];
                    }

                    
                    $where = "fvf_main_audit_id = ".$secondary_audit_id;
                    $final_data_closure_sql = "SELECT * FROM `form_via_form_main_audits` WHERE nc_id IN(SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE `fvf_main_audit_id` = ".$secondary_audit_id.")";
                    
                    $final_clousre_aduit_ids = $conn->query($final_data_closure_sql);
                    
                    foreach ($final_clousre_aduit_ids as $key => $value) {
                       $clousre_id_arr[] =  $value['fvf_main_audit_id'];
                    }
                   
                     $closureCount = count($clousre_id_arr);
                     $ColumnCount = 3;
                     $actualCount = $closureCount * $ColumnCount;
                    

                    STATIC $countArr = 0;
                    $closureDataArr = array();
                    foreach ($clousre_id_arr as $key => $value) {
                       
                        $final_sql_data = "SELECT answer as answer,answer_image as answer_image,fvf_main_field_id,fvf_main_field_name,fvf_main_field_type  FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$value;

                        $questions_answer = $conn->query($final_sql_data);
             
                        foreach ($questions_answer as $key => $data) {
                          
                          $closureDataArr[] = $data;
                           

                        }
                     }
                      
                     $newArrays = array_chunk($closureDataArr,$closureCount); //echo "<pre>"; print_r($newArrays);
                     $arrData = array();
                     foreach ($newArrays as $key => $value) {
                       if($value[0]['fvf_main_field_id'] == '120563'){
                         $arrData[] = $value[0]['answer'];
     
                       }
                     }


                     //echo "<pre>"; print_r($arrData);
                     
                     $answerDataArr = implode("----",$arrData);
                     $arrAnwerData = array();

                     if($closureCount == 1){
                            foreach ($newArrays as $key => $value) {
                            if($value[0]['fvf_main_field_id'] == '120564'){
                            $arrAnwerData[] = $value[0]['answer_image'];
     
                            }
                         }
                     }
                     else{

                        foreach ($newArrays as $key => $value) {
                        if($value[1]['fvf_main_field_id'] == '120564'){
                           $arrAnwerData[] = $value[1]['answer_image'];
     
                         }
                       }
                     }
                     
                     
                     //echo "<pre>"; print_r($arrAnwerData);
                     $anwerDataArr = implode("----",$arrAnwerData);
                    
                     


                     if($closureCount == 1){

                          $arrAnwerDataNew = array();
                         foreach ($newArrays as $key => $value) {
                         if($value[0]['fvf_main_field_id'] == '120565'){
                           $arrAnwerDataNew[] = $value[0]['answer'];
     
                        }
                      }
                     }
                     else {
                         $arrAnwerDataNew = array();
                        foreach ($newArrays as $key => $value) {
                        if($value[2]['fvf_main_field_id'] == '120565'){
                           $arrAnwerDataNew[] = $value[2]['answer'];
     
                       }
                     }
                    }
                     

                     //echo "<pre>"; print_r($arrAnwerDataNew);
                     $anwerActualDataArr = implode("----",$arrAnwerDataNew);
                     $feildArr = array();

                     if($closureCount > 1){
                     foreach ($newArrays as $key => $value) {
                         $feildArr[] = $value[$key]['fvf_main_field_name'];
                      }
                     }
                     else{
                       foreach ($newArrays as $key => $value) {
                         $feildArr[] = $value[0]['fvf_main_field_name'];
                      }
                     }
                     //echo "<pre>"; print_r($feildArr); 



                     


                     
                     $finalClosureDataArr = array();
                     array_push($finalClosureDataArr,$answerDataArr,$anwerDataArr,$anwerActualDataArr);
                     //echo "<pre>"; print_r($finalClosureDataArr); 
                     
                     $answerDataArrstatic = false;
                     $arrAnwerDatastatic = false;
                     $fdata = false;
                     foreach ($finalClosureDataArr as $key => $value_q) {  ?>
                      
                     <tr>
                            <td><strong><?=htmlspecialchars((string) $feildArr[$key], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            
                            
                            

                            <?php 
                            if($answerDataArrstatic == false){
                            foreach ($arrData as $value) { ?>
                                   <td><?=htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?></td>
                            <?php  } ?>
                            <?php $answerDataArrstatic = true; } ?>
                      
                            
                            <?php 
                            if(($arrAnwerDatastatic == false) && ($key == '1')) {
                              
                            foreach ($arrAnwerData as $value) { 
                             $site_url_answer_images = SITE_URL_NEW."uploads/form_via_form/answer_images/";
                              ?>
                                   <td><a href="<?=htmlspecialchars((string) ($site_url_answer_images.$value), ENT_QUOTES, 'UTF-8');?>" target="_blank" rel="noopener noreferrer"><img src="<?=htmlspecialchars((string) ($site_url_answer_images.$value), ENT_QUOTES, 'UTF-8');?>" class='audit-img'> </a></td>
                            <?php  } ?>
                            <?php $arrAnwerDatastatic = true; } ?>
                            
                           

                            <?php 
                            if(($fdata == false) && ($key == '2')) {
                              
                            foreach ($arrAnwerDataNew as $value) { ?>
                                   <td><?=htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?></td>
                            <?php  } ?>
                            <?php $fdata = true; } ?>
                            
                           
                      </tr>

                     <?php } ?>



            




              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

 <style type="text/css">
  div.m-content{
    min-height: 700px !important;
  }
</style>
</div>
      </div>
      <!-- end:: Body -->
<!-- begin::Footer -->
      <footer class="m-grid__item   m-footer " style="position: absolute;margin-bottom: -20px; background-color: #f2f3f8;box-shadow:none;" ><!-- style="display: none;" -->
        <div class="m-container m-container--fluid m-container--full-height m-page__container">
          <div class="m-stack m-stack--flex-tablet-and-mobile m-stack--ver m-stack--desktop">
            <div class="m-stack__item m-stack__item--left m-stack__item--middle m-stack__item--last" style="text-align:right;">
              <span class="m-footer__copyright">
                Copyright &copy; <?=date('Y');?> All Right Reserved | Designed & Developed by NRV DesignX Pvt Ltd
              </span>
            </div>
            
          </div>
        </div>
      </footer>
      <!-- end::Footer -->
    </div>
    <!-- end:: Page -->

    <div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">              
          <div class="modal-body">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <img src="" class="imageviewmodelclass" style="width: 100%;height: 300px;" >
          </div>
        </div>
      </div>
    </div>
                   
    <!-- begin::Quick Nav -->

    <script type="text/javascript">
      var site_url = "<?php echo ASSET_RESOURCE; ?>/";
    </script> 
    
      <!--begin::Base Scripts -->
    <script src="<?php echo ASSET_RESOURCE; ?>/assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
    <script src="<?php echo ASSET_RESOURCE; ?>/assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
    <!--end::Base Scripts -->   
        <!--begin::Page Snippets -->
    <script src="<?php echo ASSET_RESOURCE; ?>/assets/app/js/dashboard.js" type="text/javascript"></script>
    <!--end::Page Snippets -->

    <script src="<?php echo ASSET_RESOURCE; ?>/assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

    <script src="<?php echo ASSET_RESOURCE; ?>/assets/js/validator/validation.js?<?=time();?>" type="text/javascript"></script>
    <script src="<?php echo ASSET_RESOURCE; ?>/assets/js/validator/jquery.validate.js" type="text/javascript"></script>
    
    <script src="<?php echo ASSET_RESOURCE; ?>/assets/js/serverJS/serverAjaxCall.js?<?=time();?>" type="text/javascript"></script>

    

  </body>
  <!-- end::Body -->
</html>
<style>
  .m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active > .m-menu__heading .m-menu__link-text, .m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active > .m-menu__link .m-menu__link-text{
    color: #F68667 !important;
  }
  .m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active > .m-menu__heading .m-menu__link-icon, .m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active > .m-menu__link .m-menu__link-icon{
    color: #F68667 !important;
  }
</style>
<script type="text/javascript">
  $(function(){
      var url = window.location.href;
      $(".m-menu__nav a").each(function() {
          if(url == (this.href)) {
              $(this).closest("li").addClass("m-menu__item--active");
          }
      });
      $(".m-menu__subnav a").each(function() {
          if(url == (this.href)) {
              $(this).closest("li").addClass("m-menu__item--active");
          }
      });
  });
</script>
<script type="text/javascript">
    var timeout = 3000; // in miliseconds (3*1000)
    var timeout_ermsg = 5000;
    $('.alert-success').delay(timeout).fadeOut(300);
    $('.alert-danger').delay(timeout_ermsg).fadeOut(300);
    $('.alert_msg_ajax').delay(timeout).fadeOut(300);
</script>

<script type="text/javascript">
    function readImageUpload(input) {
      if(input.files[0] && input.files[0].type.split('/')[0] === 'image'){
          if (input.files && input.files[0]) {
              var reader = new FileReader();
              reader.onload = function (e) {
                  $('#imagepreview')
                      .attr('src', e.target.result)
                      .width(100)
                      .height(100);
              };
              reader.readAsDataURL(input.files[0]);
          }
      }
      else
      {
        alert('Please Upload a image');
        return false
      }
    }
</script>
<script type="text/javascript">
   $('.imageviewlargepopup').on('click',function(e){
     e.preventDefault();
     $('.imageviewmodelclass').attr('src', $(this).find('img').attr('src'));
     $('#imagemodal').modal('show');   
   }); 
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-165877172-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-165877172-1');
</script>


<link rel="stylesheet" type="text/css" href="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/buttons.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo ASSET_RESOURCE; ?>/assets/css/datatable_custom.css">

<!-- datatable export -->
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/buttons.flash.min.js"></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/jszip.min.js "></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/pdfmake.min.js"></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/vfs_fonts.js"></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/externaljscss/datatable/buttons.html5.min.js"></script>

<!-- datatable old required js -->
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/demo/demo3/custom/components/datatables_4/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/demo/demo3/custom/components/datatables_4/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/demo/demo3/custom/components/datatables_4/extensions/Scroller/js/dataTables.scroller.min.js"></script>
<script type="text/javascript" src="<?php echo ASSET_RESOURCE; ?>/assets/demo/demo3/custom/components/datatables_4/plugins/bootstrap/dataTables.bootstrap.js"></script>


<!--  end  -->
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [],
        "paging": false,
        aoColumnDefs: [
          {
                bSortable: false,
                aTargets: [ 0 ]
            },
            {
                bSortable: false,
                aTargets: [ 1 ]
            },
            {
                bSortable: false,
                aTargets: [ 2 ]
            },
            {
                bSortable: false,
                aTargets: [ 3 ]
            }
        ]
    });

    /*$('#sample_1 th').each(function() { 
      // debugger;
    var colspanValue = $(this).attr('colspan'); 
    if(colspanValue == 1){
      $(this).attr('colspan','<?php echo htmlspecialchars((string) max($total_c), ENT_QUOTES, 'UTF-8'); ?>');
    }
    console.log('Current colspan:', colspanValue); 
    });*/ // Change the colspan attribute of all td elements $('#myTable td').attr('colspan', '3'); 
</script>

<script type="text/javascript">
  $('.DynamicSelect').select2({
    placeholder:"--- Select Value ---"
    });
</script>
