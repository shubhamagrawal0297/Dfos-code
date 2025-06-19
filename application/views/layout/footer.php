<style type="text/css">
	div.m-content {
		min-height: 587px !important;
	}

	/* @maulik@09102024 - ## scrollToTop and scrollToBottom icon */
	#scrollToTopBtn,
	#scrollToBottomBtn {
		display: none;
		position: fixed;
		bottom: 30px;
		right: 30px;
		z-index: 99;
		/* background-color: #555; */
		color: white;
		border: none;
		padding: 0px;
		cursor: pointer;
		width: 30px;
		height: 30px;
		border-radius: 50%;
		text-align: center;
		line-height: 22px;
		transition: background-color .3s, opacity .5s, visibility .5s;
		/* transition: background-color 0.3s ease-in-out; */
		transform: scale(1.5);
	}

	#scrollToTopBtn:hover,
	#scrollToBottomBtn:hover {
		transform: scale(1.8);
	}

	button img {
		width: 30px;
		/* Adjust the size of the image */
		height: 30px;
		/* Adjust the size of the image */
	}

	button:focus {
		outline: none;
		/* Remove focus outline */
	}

	/* @mitesh@04122024 - To prevent dropdown overlapping on header */
	.select2-dropdown{
		z-index: 99;
	}
</style>
</div>
</div>
<!-- end:: Body -->
<!-- begin::Footer -->
<footer class="m-grid__item		m-footer " style="position: absolute;margin-bottom: -20px; background-color: #f2f3f8;box-shadow:none;"><!-- style="display: none;" -->
	<div class="m-container m-container--fluid m-container--full-height m-page__container">
		<div class="m-stack m-stack--flex-tablet-and-mobile m-stack--ver m-stack--desktop">
			<div class="m-stack__item m-stack__item--left m-stack__item--middle m-stack__item--last" style="text-align:right;">
				<span class="m-footer__copyright">
					Copyright &copy; <?= date('Y'); ?> All Right Reserved | Designed & Developed by NRV DesignX Pvt Ltd
				</span>
			</div>

		</div>
	</div>
	<!-- @maulik@09102024 - ## scrollToTop and scrollToBottom icon -->
	<button id="scrollToTopBtn" onclick="scrollToTop()">
		<!-- <i class="fa fa-long-arrow-up"></i> -->
		<img src="<?= site_url(); ?>/assets/image_used/up_arrow.png">
	</button>

	<button id="scrollToBottomBtn" onclick="scrollToBottom()">
		<!-- <i class="fa fa-long-arrow-down"></i> -->
		<img src="<?= site_url(); ?>/assets/image_used/down_arrow.png">
	</button>
</footer>
<!-- end::Footer -->
</div>
<!-- end:: Page -->

<div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
				<img src="" class="imageviewmodelclass" style="width: 100%;height: 300px;">
			</div>
		</div>
	</div>
</div>

<!-- begin::Quick Nav -->

<script type="text/javascript">
	var site_url = "<?= site_url(); ?>";
</script>

<!--begin::Base Scripts -->
<script src="<?= site_url(); ?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<!--end::Base Scripts -->
<!--begin::Page Snippets -->
<script src="<?= site_url(); ?>assets/app/js/dashboard.js" type="text/javascript"></script>
<!--end::Page Snippets -->

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script src="<?= site_url(); ?>assets/js/validator/validation.js?<?= time(); ?>" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script src="<?= site_url(); ?>assets/js/serverJS/serverAjaxCall.js?<?= time(); ?>" type="text/javascript"></script>
<!-- @mitesh@08082024 - Downloaded the sweetalert js and load it -->
<!-- <script src="<?= site_url(); ?>assets/js/sweetalert.min.js"></script> -->
<script src="<?= site_url(); ?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script>
</body>
<!-- end::Body -->

</html>
<style>
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav>.m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active>.m-menu__heading .m-menu__link-text,
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav>.m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active>.m-menu__link .m-menu__link-text {
		color: #F68667 !important;
	}

	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav>.m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active>.m-menu__heading .m-menu__link-icon,
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav>.m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active>.m-menu__link .m-menu__link-icon {
		color: #F68667 !important;
	}

	.loader {
		display: inline-block;
		width: 10px;
		height: 10px;
		border: 2px solid rgba(255, 255, 255, 0.6);
		border-radius: 50%;
		border-top-color: #ffffff;
		animation: spin 0.8s linear infinite;
		margin-right: 4%;
		margin-top: 12%;
	}

	@keyframes spin {
		0% {
			transform: rotate(0deg);
		}

		100% {
			transform: rotate(360deg);
		}
	}
</style>
<script type="text/javascript">
	$(function() {
		var url = window.location.href;
		$(".m-menu__nav a").each(function() {
			if (url == (this.href)) {
				$(this).closest("li").addClass("m-menu__item--active");
			}
		});
		$(".m-menu__subnav a").each(function() {
			if (url == (this.href)) {
				$(this).closest("li").addClass("m-menu__item--active");
			}
		});

		// Start@mitesh@22042024#scoring_in_hidden_question
		$(".number-input").keypress(function (e)
		{
			if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57))
			{
				event.preventDefault();
			}
		});

		$('.number-only-input').on('input', function() {
			$(this).val($(this).val().replace(/[^0-9]/g, ''));
		});

		$(".number-input").bind('paste', function ()
		{
			var self = this;
			setTimeout(function ()
			{
				if (!/^\d*(\.\d{1,3})+$/.test($(self).val()))
					$(self).val('');
			}, 0);
		});
		// End@mitesh@22042024#scoring_in_hidden_question

		//@mitesh@15112024#notificationCountViaAjax
		//@maulik@27112024#setTimeout
		setTimeout(function () {
			if ($(".notification-count").length) {
				$.ajax({
					url: '<?= site_url() . "admin/ttm_notification_count" ?>',
					method: 'get',
					async: true,
					beforeSend: function() {
						$("#loading_ajax").hide();
						$(".notification-count").show();
						$(".notification-count .badge1").html('<span class="loader"></span>');
					},
					success: function(response) {
						if (response) {
							$(".notification-count").show();
							$(".notification-count .badge1").text(response);
						} else {
							$(".notification-count").hide();
							$(".notification-count .badge1").text("");
						}
					},
					error: function() {
						$(".notification-count").hide();
						$(".notification-count .badge1").text("");
					}
				});
			}
		}, 1000);

	});
	$(document).ready(function () {
        //ajaxTableLoad();
        $('.hidden').css('visibility', 'visible');
    });
</script>
<script type="text/javascript">
	var timeout = 7000; // in miliseconds (3*1000)
	var timeout_ermsg = 7000;
	$('.alert-success').delay(timeout).fadeOut(300);
	$('.alert-danger').delay(timeout_ermsg).fadeOut(300);
	$('.alert_msg_ajax').delay(timeout).fadeOut(300);
</script>

<script type="text/javascript">
	function readImageUpload(input) {
		if (input.files[0] && input.files[0].type.split('/')[0] === 'image') {
			if (input.files && input.files[0]) {
				var reader = new FileReader();
				reader.onload = function(e) {
					$('#imagepreview')
						.attr('src', e.target.result)
						.width(100)
						.height(100);
				};
				reader.readAsDataURL(input.files[0]);
			}
		} else {
			alert('Please Upload a image');
			return false
		}
	}
</script>
<script type="text/javascript">
	$('.imageviewlargepopup').on('click', function(e) {
		e.preventDefault();
		$('.imageviewmodelclass').attr('src', $(this).find('img').attr('src'));
		$('#imagemodal').modal('show');
	});
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-165877172-1"></script>
<script>
	window.dataLayer = window.dataLayer || [];

	function gtag() {
		dataLayer.push(arguments);
	}
	gtag('js', new Date());

	gtag('config', 'UA-165877172-1');
</script>
<script>
	function formatJsDate(dateString) {
		return moment(dateString, 'YYYY-MM-DD HH:mm:ss').format('DD-MM-YYYY LTS');
	}

	function showSweetAlert(url) {
		Swal.fire({
			title: 'Are you sure?',
			text: "You won't be able to revert this!",
			//icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Yes, delete it!',
			cancelButtonText: 'No, cancel!',
			allowOutsideClick: false, // This prevents closing the modal on outside click
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = url;
			}
		});
	}
</script>
<script type="text/javascript">
	$(function() {
		$("a.show_loader").click(function() {
			$("#loading_ajax").show();
		});
	});
</script>

<!-- @maulik@09102024 - ## scrollToTop and scrollToBottom icon -->
<script type="text/javascript">
	// Scroll to the top of the document and hide the button after reaching the top
	function scrollToTop() {
		window.scrollTo({
			top: 0,
			behavior: 'smooth'
		});

		// Check if the scroll is completed using requestAnimationFrame
		function checkIfScrolledToTop() {
			if (window.scrollY === 0) {
				// Hide the "scroll to top" button after reaching the top
				document.getElementById("scrollToTopBtn").style.display = "none";
			} else {
				// Keep checking until the scroll is finished
				requestAnimationFrame(checkIfScrolledToTop);
			}
		}

		requestAnimationFrame(checkIfScrolledToTop);
	}

	// Scroll to the bottom of the document
	function scrollToBottom() {
		window.scrollTo({
			top: document.documentElement.scrollHeight,
			behavior: 'smooth'
		});
	}

	// Show/hide buttons based on scroll position
	window.onscroll = function() {
		toggleScrollButtons();
	};

	function toggleScrollButtons() {
		let scrollTopBtn = document.getElementById("scrollToTopBtn");
		let scrollBottomBtn = document.getElementById("scrollToBottomBtn");

		// Show the "scroll to bottom" arrow after scrolling down 100px
		if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
			scrollBottomBtn.style.display = "block"; // Show bottom arrow
			// scrollBottomBtn.style.visibility = "visible"; // Show bottom arrow

		} else {
			scrollBottomBtn.style.display = "none"; // Hide bottom arrow
			// scrollBottomBtn.style.visibility = "hidden"; // Hide bottom arrow
		}

		// Show the "scroll to top" button after scrolling down 300px
		if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
			scrollTopBtn.style.display = "block"; // Show top arrow
			// scrollTopBtn.style.visibility = "visible"; // Show top arrow

		} else {
			scrollTopBtn.style.display = "none"; // Hide top arrow
			// scrollTopBtn.style.visibility = "hidden"; // Hide top arrow
		}

		// Hide the "scroll to bottom" arrow if user is at the bottom
		if ((window.innerHeight + window.scrollY) >= document.documentElement.scrollHeight) {
			scrollBottomBtn.style.display = "none";
			// scrollBottomBtn.style.visibility = "hidden";
		}
	}


	
	//@bhavesh@18062025 - Dropdown Manager with Full Interaction Support
	// Dropdown Manager with Full Interaction Support
	// Robust Dropdown Manager with Error Handling
	var DropdownManager = {
		init: function() {
			try {
				this.cleanupEventHandlers();
				this.setupDropdowns();
				this.setupModalIntegration();
				this.setupItemHandlers();
				this.setupDocumentClickHandler();
				//this.setupPickerWidgets(); // New method for pickers
				//console.log('DropdownManager initialized successfully');
			} catch (error) {
				console.error('Initialization error:', error);
			}
		},

		cleanupEventHandlers: function() {
			// Safely remove existing handlers
			if ($('.dropdown-toggle').length) {
				$('.dropdown-toggle').off('.dropdown');
			}
			$(document).off('.dropdownGlobal');
			$(document).off('click.dropdownOutsideClick'); // Clean up our new handler
		},

		setupDropdowns: function() {
			// Verify dropdown elements exist
			if ($('.dropdown').length === 0) {
				//console.warn('No dropdown elements found');
				return;
			}

			$('.dropdown').each(function() {
				var $dropdown = $(this);
				var $toggle = $dropdown.find('[data-toggle="dropdown"]');
				var $menu = $dropdown.find('.dropdown-menu');

				// Verify elements exist before manipulation
				if ($toggle.length && $menu.length) {
					// Move menu to body if not already there
					if (!$menu.parent().is('body')) {
						$menu.detach().appendTo('body').data('parent', $dropdown);
					}

					// Safe toggle handler
					$toggle.off('click.dropdown').on('click.dropdown', function(e) {
						e.preventDefault();
						//console.log('Dropdown toggle clicked');

						// Close other dropdowns
						$('.dropdown-menu').not($menu).hide();

						// Toggle with existence check
						if ($menu.length) {
							$menu.toggle();
							if ($menu.is(':visible')) {
								DropdownManager.positionMenu($toggle, $menu);
							}
						}
					});
				} else {
					//console.warn('Dropdown elements missing in:', $dropdown);
				}
			});
		},

		// Add this new method for picker widgets
		/*setupPickerWidgets: function() {
			// Timepicker with proper body attachment
			$('#end_time').timepicker({
				defaultTime: '00:00:00',
				minuteStep: 1,
				secondStep: 1,
				showSeconds: true,
				showMeridian: false,
				modalBackdrop: false,
				appendTo: 'body' // Explicitly append to body
			}).on('show.timepicker', function(e) {
				console.log('Timepicker DOM element exists:', $('.bootstrap-timepicker-widget').length > 0);
				// var widget = $('.bootstrap-timepicker-widget');
				// widget.css({
				// 	'z-index': '99999',
				// 	'display': 'block',
				// 	'position': 'fixed' // Changed from absolute to fixed
				// });

				// $('.bootstrap-timepicker-widget')
				// 	.css({
				// 		'display': 'block !important',
				// 		'opacity': '1 !important',
				// 		'visibility': 'visible !important'
				// 	})
				// 	.show();
				
				// console.log('Current display value:', 
				// 	$('.bootstrap-timepicker-widget').css('display'));

				// Bring to front when shown
            	$('.bootstrap-timepicker-widget').css('z-index', '99999');

			});

			// Datepicker with explicit container
			$('.datepicker').datepicker({
				format: 'yyyy-mm-dd',
				autoclose: true,
				todayHighlight: true,
				container: 'body' // Explicit container
			}).on('show', function(e) {
				// Bring to front when shown
            	//$('.datepicker-dropdown').css('z-index', '99999');

				$('.datepicker-dropdown').css({
					'z-index': '99999',
					'position': 'fixed'
				});
			});

			// Prevent picker clicks from triggering dropdown close
			$(document).on('click', '.bootstrap-timepicker-widget, .datepicker-dropdown', function(e) {
				e.stopPropagation();
				e.stopImmediatePropagation(); // Add this
			});
		},*/

		// NEW METHOD: Handle clicks outside dropdowns
		setupDocumentClickHandler: function() {
			$(document).off('click.dropdownOutsideClick').on('click.dropdownOutsideClick', function(e) {
				// Check if click is outside any dropdown toggle or menu
				if (!$(e.target).closest('.dropdown, .dropdown-menu').length) {
					$('.dropdown-menu').hide();
				}
			});
		},

		positionMenu: function($toggle, $menu) {
			try {
				// Verify elements exist
				if (!$toggle.length || !$menu.length) {
					console.warn('Cannot position - elements missing');
					return;
				}

				var toggleRect = $toggle[0].getBoundingClientRect();
				var menuHeight = $menu.outerHeight();
				var spaceBelow = window.innerHeight - toggleRect.bottom;
				var spaceAbove = toggleRect.top;
				var scrollY = window.scrollY || document.documentElement.scrollTop;
				var windowHeight = window.innerHeight;
				
				// var topPosition = (spaceBelow > menuHeight) 
				// 	? toggleRect.bottom + window.scrollY 
				// 	: toggleRect.top + window.scrollY - menuHeight;

				// Determine best position (prioritize below if possible)
				let topPosition;
				if (spaceBelow > menuHeight || spaceBelow > spaceAbove) {
					// Position below toggle (preferred)
					topPosition = toggleRect.bottom + scrollY;
				} else {
					// Position above toggle (fallback)
					topPosition = toggleRect.top + scrollY - menuHeight;
					
					// If still not enough space above, adjust to fit
					if (topPosition < scrollY) {
						// Show what fits at the top
						menuHeight = Math.min(menuHeight, spaceAbove);
						topPosition = scrollY;
						$menu.css('max-height', spaceAbove + 'px');
						$menu.css('overflow-y', 'auto');
					}
				}
				
				// Safely set styles
				$menu.css({
					'position': 'absolute',
					'top': topPosition + 'px',
					'left': (toggleRect.left + window.scrollX - 120) + 'px',
					'z-index': 1070,
					'max-height': windowHeight * 0.8 + 'px' // Never exceed 80% of viewport
				});
				// Add scroll if needed (after measuring final height)
				if ($menu[0].scrollHeight > $menu.innerHeight()) {
					$menu.css('overflow-y', 'auto');
				}
			} catch (error) {
				console.error('Positioning error:', error);
			}
		},

		setupModalIntegration: function() {
			// Safe modal handlers
			$(document).on('show.bs.modal.dropdownGlobal', '.modal', function() {
				$('.dropdown-menu').hide();
				// Hide any visible pickers when modal opens
            	//$('.bootstrap-timepicker-widget, .datepicker-dropdown').hide();
			});

			$(document).on('hidden.bs.modal.dropdownGlobal', '.modal', function() {
				setTimeout(function() {
					DropdownManager.init();
				}, 100);
			});
		},

		setupItemHandlers: function() {
			// Safe item handler with existence check
			$(document).on('click.dropdownGlobal', '.dropdown-menu a', function(e) {
				var $item = $(this);
				var $menu = $item.closest('.dropdown-menu');
				
				// Handle regular links
				if ($item.attr('href') && $item.attr('href') !== '#') {
					return true; // Allow default navigation
				}
				
				// Handle modal triggers
				if ($item.data('toggle') === 'modal') {
					e.preventDefault();
					var target = $item.attr('data-target');
					if (target && $(target).length) {
						$menu.hide();
						$(target).modal('show');
					}
					return false;
				}
				
				// Default handling
				e.preventDefault();
				if ($menu.length) {
					$menu.hide();
				}
				
				// Add your custom click handling here
			});
		}
	};

	// Safe initialization
	$(document).ready(function() {
		// Verify jQuery is loaded
		if (typeof jQuery === 'undefined') {
			//console.error('jQuery is not loaded');
			return;
		}
		
		DropdownManager.init();
		
		// Safe AJAX complete handler
		$(document).ajaxComplete(function() {
			setTimeout(function() {
				DropdownManager.init();
			}, 100);
		});
	});

	// Safe DataTables integration
	if ($.fn.DataTable && $('#sample_1').length) {
		$('#sample_1').on('draw.dt', function() {
			setTimeout(function() {
				DropdownManager.init();
			}, 100);
		});
	}
	// Close dropdowns when clicking outside
	//@bhavesh@18062025 - End Dropdown Manager with Full Interaction Support
	

</script>
