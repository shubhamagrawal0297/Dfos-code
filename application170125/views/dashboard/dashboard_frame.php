<?php
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];
$company_name = $this->session->userdata("company_data")['company_name'];
$module_name = $this->session->userdata("is_user_logged_in")['module_name'];
$email = isset($this->session->userdata("is_user_logged_in")['USER_EMAIL']) ? $this->session->userdata("is_user_logged_in")['USER_EMAIL'] : ''; 
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$module_type = isset($this->session->userdata("is_user_logged_in")['module_type']) ? $this->session->userdata("is_user_logged_in")['module_type'] : "audit";
$selected_module = isset($this->session->userdata("is_user_logged_in")['selected_module']) ? $this->session->userdata("is_user_logged_in")['selected_module'] : "";

$array_logo = array("name_logo"=>"yes","login_logo"=>"yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$name_logo = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];

?>
<!-- <!DOCTYPE html> -->
<html>
<head>
    <meta charset="utf-8" />
    <title>
        <?=APP_TITLE;?> | Dashboard
    </title>
    <meta name="description" content="Latest updates and statistic charts">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!--begin::Web font -->
    <script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
    <script>
      WebFont.load({
        google: {"families":["Montserrat:300,400,500,600,700","Roboto:300,400,500,600,700"]},
        active: function() {
            sessionStorage.fonts = true;
        }
      });
    </script>
    <link rel="shortcut icon" href="<?=$login_logo;?>" />
</head>
<body style="margin:0;overflow: hidden;">
    <iframe id="iframe" src="<?=site_url();?>admin/dashboard/iot?resource_id=<?=$resource_id;?>" style="    margin: -2px; width: 100%;" width="100%" height="100%" ></iframe>
</body>
</html>

<script>
    window.setInterval(function() {
        reloadIFrame()
    }, 30000);

    function reloadIFrame() {
        console.log('reloading..');
        document.getElementById('iframe').contentWindow.location.reload();
    }
</script>