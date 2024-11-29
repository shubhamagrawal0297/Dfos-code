<style type="text/css">
	div.m-content{
		min-height: 700px !important;
	}
</style>
</div>
			</div>
			<!-- end:: Body -->
<!-- begin::Footer -->
			<footer class="m-grid__item		m-footer " style="position: absolute;margin-bottom: -20px; background-color: #f2f3f8;box-shadow:none;" ><!-- style="display: none;" -->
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
			var site_url = "<?=site_url();?>";
		</script>	
		
    	<!--begin::Base Scripts -->
		<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
		<!--end::Base Scripts -->   
        <!--begin::Page Snippets -->
		<script src="<?=site_url();?>assets/app/js/dashboard.js" type="text/javascript"></script>
		<!--end::Page Snippets -->

		<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

		<script src="<?=site_url();?>assets/js/validator/validation.js?<?=time();?>" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
		
		<script src="<?=site_url();?>assets/js/serverJS/serverAjaxCall.js?<?=time();?>" type="text/javascript"></script>

		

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


