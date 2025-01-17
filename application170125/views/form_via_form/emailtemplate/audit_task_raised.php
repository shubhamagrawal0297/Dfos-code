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
      <p><?=$audit_data->audited_by;?> has assiged task to you for <?=$audit_data->form_name;?>. here is the details of that task</p>
      <div class="header">
        <div class="details">
          <p><strong>Checksheet Name</strong> : <?=$audit_data->form_name;?></p>
          <p><strong>Audit Date</strong> : <?=$audit_data->created_at;?></p>
          <p><strong>Audited By</strong> : <?=$audit_data->audited_by;?></p>
        </div>
      </div>
        <div class="section">
            <div class="question-block">
              <p><strong>Question : </strong> <?=$task->question_name;?></p>
              <p><strong>Answer : </strong> <?=$task->answer;?></p>
              <p><strong>Target Date : </strong> <?=$task->task_target_date;?></p>
              <p><strong>Remark :</strong> <?=$task->nc_remark;?> </strong></p>
          </div>
        </div>
    </div>
</body>
</html>
