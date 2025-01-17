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
      <p><?=$approver_data->name;?> has just <?=$approve_status_name;?> the audit submitted by you.</p>
      <div class="header">
        <div class="details">
          <p><strong>Checksheet Name</strong> : <?=$audit_data->form_name;?></p>
          <p><strong>Audit Date</strong> : <?=$audit_data->created_at;?></p>
          <p><strong>Audited By</strong> : <?=$audit_data->audited_by;?></p>
        </div>
      </div>
        <div class="section">
            <div class="question-block">
              <p><strong>Approve Status : </strong> <?=$approve_status_name;?></p>
              <p><strong>Approver Remark : </strong> <?=$audit_data->approver_remark;?></p>
              <p><strong>Approved At : <?=$audit_data->approve_at;?> </strong></p>
          </div>
        </div>
    </div>
</body>
</html>
