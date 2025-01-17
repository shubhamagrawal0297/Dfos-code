<?php header("Content-Type: text/html;charset=UTF-8"); ?>
<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<div>
	<p> <strong>Dear, <?php echo $tasks_responsibility_user_name; ?> </strong> </p>
	<strong>Form Submission Details </strong>
    <p>Form Name : <?php echo $fvf_main_form_name; ?> </p>
    <p>Submitted By : <?php echo $submitted_by; ?> </p>
    <p>Target date : <?php echo $task_target_date; ?> </p>
    
    <?php echo $this->load->view('form_via_form/nc_email/nc_email_linkcreate.php', $fvf_main_audit_id, TRUE); ?>
	</div>
</body>
</html>
