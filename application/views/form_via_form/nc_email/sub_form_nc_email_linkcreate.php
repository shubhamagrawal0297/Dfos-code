<?php header("Content-Type: text/html;charset=UTF-8"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<div>
	<?php 
     $closurelink = base_url()."admin/web/formviaform/sub/auditedform/detail/".$fvf_main_audit_id."?fvf_sub_form_id=".$fvf_sub_form_id."&fvf_sub_audit_id=".$fvf_sub_audit_id; 
               
    ?>
    <p>Closure link : <a href="<?php echo $closurelink; ?>"><?php echo $closurelink; ?></a></p>
	</div>
</body>
</html>
