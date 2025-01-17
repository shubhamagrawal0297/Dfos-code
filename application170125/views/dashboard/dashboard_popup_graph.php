<?php $this->load->view("layout/header_popup"); ?>
<!--  Google Charts  -->
<script src="<?=site_url();?>assets/js/google_charts/jquery.min.js"></script>
<script src="<?=site_url();?>assets/js/google_charts/bootstrap.min.js"></script>
<!--  /Google Charts  -->
<div class="m-content">
 
		<div class="col-sm-12 col-md-12 col-lg-12 ">

<div class="m-portlet  m-portlet--mobile">
<?php // echo $testdata; ?>
  <div class="panel-body">
<br />
        <div id="popupgraphdiv1" style="width: 100%; height: 400px;"></div>

      </div>

</div>

</div>

</div>



<!---Google Charts JS -->

<script type="text/javascript" src="<?=site_url();?>assets/js/google_charts/loader.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/js/serverJS/chart_dashboard.js"></script>

<!---End of Google Charts JS -->


<?php $this->load->view("layout/footer_popup");?>