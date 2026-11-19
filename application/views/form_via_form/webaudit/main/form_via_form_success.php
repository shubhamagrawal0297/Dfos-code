<!DOCTYPE html>
<html lang="en">
<head>
  <title>DFOS</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/bootstrap/bootstrap-3.3.7.min.css">
  <script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-3.6.0.min.js"></script>
  <script src="<?= site_url(); ?>assets/externaljscss/bootstrap/bootstrap-3.4.1.min.js"></script>
</head>
<body>
<div class="container">


  <br><br>
  <div class="alert alert-success">
    <strong>Submitted Successfully</strong>
  </div>
</body>

</html>
<script type="text/javascript">
  var site_url = `<?=site_url();?>`;
  $(function(){
    <?php #openurl_redirect - @mitesh@02082024 -  Will be redirected to url specied after 3 seconds if given
    if(isset($redirectionURL) && $redirectionURL)
    {
      ?>
      setTimeout(function() {
        window.location.href = "<?=$redirectionURL?>";
      }, 1000);
      <?php
    }  
    ?>
  });
</script>
<?php $this->load->view('form_via_form/webaudit/main/formviaform_ifblock_status_apicall',["is_openurl"=>1]); ?>