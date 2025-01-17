<!DOCTYPE html>
<html>
<head>
  <title>DFOS</title>
  <style>
    .question-block{
      border: 1px solid #ccc;
      padding: 10px;
      margin-bottom: 5px;
    }
  </style>
</head>
<body>
    <div class="container">
      <p>Dear Sir,</p>
      <p><?=$subject;?></p>
      <div class="header">
        <div class="details">
          <p><strong>Checksheet Name</strong> : <?=$audit_data->form_name;?></p>
          <p><strong>Audit Date</strong> : <?=$audit_data->created_at;?></p>
          <p><strong>Audited By</strong> : <?=$audit_data->audited_by;?></p>
        </div>
      </div>
        <div class="section">
            <div class="question-block">
              <p><strong>Question : </strong> <?=$audit_data->question_name;?></p>
              <p><strong>Answer : </strong> <?=$audit_data->answer;?></p>
              <p><strong>Target Date : </strong> <?=$audit_data->task_target_date;?></p>
              <p><strong>Task Completed By :</strong> <?=$audit_data->task_closed_by;?> </strong></p>
              <p><strong>Task Completed By Email : <?=$audit_data->task_closed_by_email;?></strong></p>
              <p><strong>Task Completion Date :</strong> <?=$audit_data->task_completion_date;?> </strong></p>
              <?php 
                if($audit_data->task_completion_image):
                  $task_completion_image_url = site_url()."uploads/form_via_form/task_images/".$audit_data->task_completion_image;
              ?>
                <p><strong>Task Completion Image : </strong> : <img src="<?=$task_completion_image_url;?>" width="100"></p>
              <?php endif;?>
              <p><strong>Task Remark :</strong> <?=$audit_data->task_remark;?> </strong></p>
          </div>
        </div>
    </div>
</body>
</html>
