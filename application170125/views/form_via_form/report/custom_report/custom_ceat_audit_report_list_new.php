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
<?php define("ASSET_RESOURCE", base_url()); ?>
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
<!-- <script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.13.4/filtering/row-based/range_dates.js"></script> -->

<!-- End making Pagination and Proxy date Edit/Show :changes by vipin@14Apr2023 --> 

<div class="m-content">
  <div class="row">
    <div class="col-md-12">
      <div class="AuditView" style="border-radius: 0;text-align: center;">
        <strong style="text-align: center;font-size: 15px;">Sumbission List View</strong>
        <a href="<?=$_SERVER['HTTP_REFERER']?>" style="float: right;margin-top: -7px;" class="btn btn-secondary mb-2 ml-0">BACK</a>
      </div>
      <div class="AuditView">
        <div class="AuditData row">
          <div class="col-md-12">
            <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
            <tbody>  
               <thead>
                        <tr>
                            <th>Sumbission ID</th>
                            <th>Main Form Name</th>
                            <th>Audit Date</th>
                        </tr>
              </thead>
                        







                        <?php 
                               
                               
                               $sql = "SELECT created_at, fvf_main_audit_id , is_secondary_audit, nc_id, (SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = 5716) AS fvf_main_form_name FROM  form_via_form_main_audits WHERE fvf_main_form_id = 5716 AND is_secondary_audit= 0 order by fvf_main_audit_id DESC";
                               $main_audit = $conn->query($sql);

                              foreach ($main_audit as  $aduit_detail) {
                             
                        ?>

                        <tr>
                             <td><a href="<?= site_url(); ?>admin/formviaform/custom-report-audit-detail/view?audit_id=<?php echo $aduit_detail['fvf_main_audit_id']; ?>" class="btn btn-light-primary font-weight-bold"><?php echo $aduit_detail['fvf_main_audit_id']; ?></a></td>
                             <td><?php echo $aduit_detail['fvf_main_form_name']; ?></td> 
                             <td><?php echo $aduit_detail['created_at']; ?></td>
                        </tr>
                        <?php  } ?>

            
             </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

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
        "paging": true,
        buttons: [],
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
</script>

<script type="text/javascript">
  $('.DynamicSelect').select2({
    placeholder:"--- Select Value ---"
    });
</script>

