<?php
 $user_id = $userId;
 $user_role = $userole;  
 $module_id = $moduleId; 

?>
<!DOCTYPE html>
<html lang="en" > 
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Dashboard
		</title>
		<script type="text/javascript">
      window.onbeforeunload = function() {
      	var data = window.confirm("Did you save your stuff?");
        
      }
    </script>
		<meta name="description" content="Latest updates and statistic charts">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta http-equiv="Cache-Control" content="no-cache" />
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
		<!--end::Web font -->
        <!--begin::Base Styles -->
		<link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
		<link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Base Styles -->
		<!-- <link rel="shortcut icon" href="<?=site_url();?>assets/image_used/favicon.png" /> -->
		<!-- <link rel="shortcut icon" href="<?=site_url();?>assets/image_used/logo_login.png" /> -->
		<link rel="shortcut icon" href="" />
		<link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
		<style type="text/css">
			/*.search_txt{
				padding: 11px 20px;
			  	font-size: 14px;
			  	background-color: #F3F6F9;
			  	float: right;
			  	margin-left: -10px;
			  	border: none;
    			border-right: 1px solid #F3F6F9;
    			color: #74777b;
    			border-top-right-radius: 25px 25px;
    			border-bottom-right-radius: 25px 25px;
			}
			.search_txt:focus{
				color: #575962;
    			box-shadow: none;
    			background-color: #F3F6F9;
    			outline: none;
			}*/
			/*.sub_btn{
			  	padding: 9px 10px;
			  	background: #ddd;
			  	font-size: 18px;
			  	border: none;
			  	color: #74777b;
			  	cursor: pointer;
			  	background-color: #F3F6F9;
			  	border-top-left-radius: 25px 25px;
    			border-bottom-left-radius: 25px 25px;
			}
			button.sub_btn:hover {
			  background: #F3F6F9;
			}*/
			#m_header_nav{
				/*background-color: #1CBFDD;*/
				/*background-color: rgb(31,115,188);*/
				background-color: rgb(30,62,158);
			}
		</style>

	</head>
	<!-- end::Head -->
    <!-- end::Body -->
	<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >

	<div id="loading_ajax"></div>
	
		<!-- begin:: Page -->
		<div class="m-grid m-grid--hor m-grid--root m-page">
			<!-- BEGIN: Header -->
			<header class="m-grid__item    m-header "  data-minimize-offset="200" data-minimize-mobile-offset="200" >
				<div class="m-container m-container--fluid m-container--full-height">
					<div class="m-stack m-stack--ver m-stack--desktop">
						<div class="m-stack__item m-brand  m-brand--skin-dark ">
							<div class="m-stack m-stack--ver m-stack--general">
								<div class="m-stack__item m-stack__item--middle m-stack__item--left m-brand__logo">
									<a href="<?=site_url();?>admin/dashboard?clear=1" class="m-brand__logo-wrapper">
										<img alt="" src="<?=$other_data->form_logo_url ?? "";?>" width="100"/>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</header>
			<!-- END: Header -->		
		<!-- begin::Body -->
			<div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body pl-0" style="display: block;width: 100%;">
				
				<!-- BEGIN: Left Aside -->
				<!-- <button class="m-aside-left-close m-aside-left-close--skin-dark" id="m_aside_left_close_btn">
					<i class="la la-close"></i>
				</button>
				<div id="m_aside_left" class="m-grid__item	m-aside-left  m-aside-left--skin-dark "> -->

				<?php //$this->load->view("layout/sidebar_open_url");?>


<?php
	$is_web_view = isset($this->session->userdata("is_user_logged_in")['is_web_view']) ? $this->session->userdata("is_user_logged_in")['is_web_view'] : '';
	if($is_web_view):
?>
	<style type="text/css">
        .m-aside-left--fixed .m-body{
            padding-left: 0px !important;
        }
        #m_aside_left{
            display: none;
        }
        .m-grid__item.m-grid__item--fluid.m-grid.m-grid--ver-desktop.m-grid--desktop.m-body{
            padding-top: 0px !important;
        }
        header{
            display: none;
        }
        footer{
            display: none;
        }
    </style>
<?php
  endif;
?>