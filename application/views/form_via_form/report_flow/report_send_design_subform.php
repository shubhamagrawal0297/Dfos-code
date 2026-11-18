<style type = "text/css">
   table {border-collapse:collapse;}
   table {border-collapse:separate;width: 100%;text-align: left;}
   
   td {
      border-style:dotted; 
      border-width:1px; 
      border-color:#000000; 
      padding: 10px;
   }
   td{
      border-style:solid; 
      border-width:1px; 
      border-color:#333333; 
      padding:10px;
   }
   th {
      border-style:dotted; 
      border-width:2px; 
      border-color:#000000; 
      padding: 10px;
   }
   th{
      border-style:solid; 
      border-width:2px; 
      border-color:#333333; 
      padding:10px;
   }
</style>
<style type="text/css">
    .AuditView{
        background: lightgrey;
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
    .plus_icon{
        font-size: 31px;
        color: orange;
        vertical-align: sub;
        margin-left: 14px;
    }
</style>
<div class="AuditView">
    <div class="AuditData row">
        <style type="text/css">
            .tasktable th{
                font-weight: bold;
            }
            .subFormBtn{
                width: 80%;
                margin: 15px 0px 5px;
                text-align: center;
                text-decoration: none;
                border:0;
                padding: 15px;
                color: black;
            }
        </style>
        <div class="col-md-8">
            <p><strong class="lableName">Audit Data</strong></p>
            <table class="table tasktable">
                <tbody>
                    <tr>
                        <th>Form Name</th>
                        <td><?=$audit_data->fvf_sub_form_name;?></td>
                    </tr>
                    <tr>
                        <th>Audited By</th>
                        <td><?=$audit_data->audited_by;?></td>
                    </tr>
                </tbody>
            </table>
            <p><strong class="lableName">Answers</strong></p>
            <table class="table tasktable">
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Answer Image</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($audit_answers as $key => $value) {
                    ?>
                        <tr>
                            <th><?=$value->fvf_sub_field_name;?></th>
                            <td><?=$value->answer;?></td>
                            <td>
                                <?php if($value->answer_image){ ?>
                                    <a href="<?=site_url();?>uploads/form_via_form/answer_images/<?=$value->answer_image;?>" target="_blank" rel="noopener noreferrer">View Image</a>
                                <?php } ?>
                            </td>
                            <td><?=$value->question_info;?></td>
                        </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>

            <?php 
              if($report_mainformquestions) {   
            ?>
              <p><strong class="lableName">Related Details</strong></p>
              <table class="table tasktable">
                  <thead>
                      <tr>
                          <th>Question</th>
                          <th>Answer</th>
                      </tr>
                  </thead>
                  <tbody>
                      <?php
                          foreach ($report_mainformquestions as $key => $value) {
                      ?>
                        <tr>
                            <th><?=$value->fvf_main_field_name;?></th>
                            <td><?=$value->answer;?></td>
                        </tr>
                      <?php
                          }
                      ?>
                  </tbody>
              </table>

            <?php } ?>

            <p style="margin-top: 20px;"><strong class="lableName">For detailed Report Please click on this link : </strong><a href="<?=site_url();?>admin/formviaform/report/view/<?=$audit_data->fvf_main_audit_id;?>">click here</a></p>
        </div>
    </div>
    </div>