<?php
$array_logo = array("login_logo"=>"yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$login_logo = $logo_data['login_logo'];print_r($res);
?>
<!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Login OTP
		</title>
		<meta name="description" content="Latest updates and statistic charts">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta http-equiv="Cache-Control" content="no-cache" />
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="Fully Featured Audit based Web Application.">
		<!--begin::Web font -->
		<script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
		<script>
          WebFont.load({
            google: {"families":["Poppins:300,400,500,600,700","Roboto:300,400,500,600,700"]},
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
		<link rel="shortcut icon" href="<?=$login_logo;?>" />
		<link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
	</head>
	<style type="text/css">
		.m-login.m-login--1 .m-login__wrapper{
			/*padding: 5% 10rem 2rem 2rem;*/
			padding: 10%;
		}
		.m-login.m-login--1 .m-login__aside{
			width: 40%;
		}
		.m-login.m-login--1 .m-login__aside{
			padding: 0;
		}
        .otp {
            margin-left:20px;
            float:left;
            width:43px;
        }
	</style>
	<!-- end::Head -->
    <!-- end::Body -->
	<body class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
		<!-- begin:: Page -->
		<div class="m-grid m-grid--hor m-grid--root m-page">
			<div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-grid--tablet-and-mobile m-grid--hor-tablet-and-mobile m-login m-login--1 m-login--signin" id="m_login">
				<div class="m-grid__item m-grid__item--order-tablet-and-mobile-2 m-login__aside">
					<div class="m-stack m-stack--hor m-stack--desktop">
						<div class="m-stack__item m-stack__item--fluid">
							<div class="m-login__wrapper">
								<div class="m-login__logo">
									<a href="#">
										<img src="<?=$login_logo;?>" class="login_logo_img">
									</a>
								</div>
								<div class="m-login__signin">
									<div class="m-login__head">
										<h3 class="m-login__title">
                                            Enter the One-Time Password (OTP) we sent to your email address
										</h3>
									</div>

									<?php $this->load->view("layout/flash_messages"); ?>
									<div class="" id="responseDiv" style="margin-top: 15px; padding: 5px; text-align: center; font-size: 16px; display: none;"></div>
									<?php
											// Encryption key and IV (use a secure, random key in production)
											//$key = bin2hex(random_bytes(32)); // 16, 24, or 32 bytes for AES-128, AES-192, AES-256
											$key = '07df08a974f8abf0ee3d9b0b067e719bfb9457feee73563f4197281676dcb42e';
											$iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));

											// Convert $otp_userData to JSON format
											$dataToEncrypt = json_encode($otp_userData);

											// Encrypt the data
											$encryptedData = openssl_encrypt($dataToEncrypt, 'aes-256-cbc', $key, 0, $iv);

											// Encode both the encrypted data and the IV in base64 to send them in a URL-friendly way
											$encryptedPayload = base64_encode($encryptedData . '::' . $iv);
											// Pass $encryptedPayload to your HTML or AJAX request
									?>
									<form class="m-login__form m-form" action="<?=site_url();?>admin/loginAction" method="post" id="otp-form" novalidate>
                                        <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                                        <input type="hidden" name="email"  id="userEmail" value="<?=$otp_userData->email?>" />
                                        <!-- <input type="text" name="dataValue"  id="dataValue" value="<?= !empty($otp_userData) ? htmlspecialchars(json_encode($encryptedPayload)) : ''; ?>" /> -->
										<input type="hidden" name="dataValue"  id="dataValue" value="<?= !empty($otp_userData) ? htmlspecialchars($encryptedPayload) : ''; ?>" />
                                        <div class="form-group">
                                            <div class="otp-input-container">
                                                <input class="text-center form-control otp m-input" type="text" id="digit-1" name="digit-1" data-next="digit-2" maxlength="1" autocomplete="off"/>
                                                <input class="text-center form-control otp m-input" type="text" id="digit-2" name="digit-2" data-next="digit-3" data-previous="digit-1" maxlength="1" autocomplete="off"/>
                                                <input class="text-center form-control otp m-input" type="text" id="digit-3" name="digit-3" data-next="digit-4" data-previous="digit-2" maxlength="1" autocomplete="off"/>
                                                <input class="text-center form-control otp m-input" type="text" id="digit-4" name="digit-4" data-next="digit-5" data-previous="digit-3" maxlength="1" autocomplete="off"/>
                                                <input class="text-center form-control otp m-input" type="text" id="digit-5" name="digit-5" data-next="digit-6" data-previous="digit-4" maxlength="1" autocomplete="off"/>
                                                <input class="text-center form-control otp m-input" type="text" id="digit-6" name="digit-6" data-previous="digit-5" maxlength="1" />
                                            </div>
                                        </div>
                                        <div class="m-login__form-action mb-3">
                                            <button type="submit" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air" style="margin-top:40px;">
                                                Verify OTP
                                            </button>
                                            <button type="button" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air" style="margin-top:40px;" id="resendOtp">
                                                Resend OTP
                                            </button>
                                        </div>
                                    </form>
								</div>
								
							</div>
						</div>
						
					</div>
				</div>
				<div class="m-grid__item m-grid__item--fluid m-grid m-grid--center m-grid--hor m-grid__item--order-tablet-and-mobile-1	m-login__content" style="background-image: url(<?=site_url();?>assets/image_used/login_bg.png)">
					<style type="text/css">
						.boxDiv{
							margin-top: 3%;
							margin-bottom: 4%;
						}
						.boxCount{
						    color: white;
						    font-size: 15px;
						    box-sizing: border-box;
						    border: 2px solid;
						    padding: 15px 5px 15px 5px;
						}
						.iconBox{
							text-align: center;
							margin-bottom: 18%;
						}
						.iconBox img{
							width: 40px;
						}
						.boxText{
							margin-bottom: 7%;
							text-align: center;
						}
						.boxText h6{ 
							font-size: 1rem;
						}	
						.boxCountNumber h2{
							font-size: 1.5rem;
						}
						.boxCountNumber{
							text-align: center;
						}
						.m-login.m-login--1 .m-login__content .m-login__msg {
						    font-size: 1.4rem;
						}
						.boxModule{
						    list-style-position: outside;
						    padding-left: 30px;
						}
						.boxModules li {
						    color: #fff;
						    font-size: 1.4rem;
						}
					</style>
					<div class="m-grid__item m-grid__item--middle">
						<h3 class="m-login__welcome">
							<!-- <?=APP_TITLE;?> -->
							<!-- <img alt="" src="<?=site_url();?>assets/image_used/logo_name.png" width="150"/> -->
						</h3>

						<!-- <div>
							<strong class="text20k">200K</strong> <span class="textcheckpoint">Check Points Digitized  Globally</span>
						</div> -->
						
						<div class="row boxDiv">
							<div class="col-md-3">
								<div class="boxCount">
									<div class="iconBox">
										<img src="<?=site_url();?>assets/image_used/loginboxicon/manufactring_plant.png">
									</div>
									<div class="boxText">
										<h6>MANUFACTURING<br>PLANTS</h6>
									</div>
									<div class="boxCountNumber">
										<h2>80+</h2>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="boxCount">
									<div class="iconBox">
										<img src="<?=site_url();?>assets/image_used/loginboxicon/checksheet.png">
									</div>
									<div class="boxText">
										<h6>CHECKSHEETS<br>DIGITIZED</h6>
									</div>
									<div class="boxCountNumber">
										<h2>40000+</h2>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="boxCount">
									<div class="iconBox">
										<img src="<?=site_url();?>assets/image_used/loginboxicon/meetings.png">
									</div>
									<div class="boxText">
										<h6>MEETINGS<br>CONDUCTED</h6>
									</div>
									<div class="boxCountNumber">
										<h2>459+</h2>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="boxCount">
									<div class="iconBox">
										<img src="<?=site_url();?>assets/image_used/loginboxicon/tags.png">
									</div>
									<div class="boxText">
										<h6>TAGS<br>GENERATED</h6>
									</div>
									<div class="boxCountNumber">
										<h2>60000+</h2>
									</div>
								</div>
							</div>
						</div>
						<div class="row" style="margin-bottom: 3%;">
							<ul class="boxModules">
								<li>
									9+ Dynamic modules & counting
								</li>
								<li>
									Digitise all your existing paperwork
								</li>
								<li>
									Conduct Meetings on the go
								</li>
								<li>
									Raise tags while having lunch
								</li>
								<!-- <li>
									Do digital audits
								</li>
								<li>
									Raise NCs
								</li>
								<li>
									Assign Tasks
								</li> -->
								<li>
									Distribute SOPs digitally and do many more things…
								</li>
							</ul>
						</div>
						<p class="m-login__msg">
							An Efficient & productive way to conduct your all the audit activities. 
							Ultimate auditing mobile application & web based portal to track all 
							your activities & results
						</p>

					</div>
				</div>
			</div>
		</div>
		<!-- end:: Page -->
    	<!--begin::Base Scripts -->
		<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
		<!--end::Base Scripts -->   
        <!--begin::Page Snippets -->
		<script src="<?=site_url();?>assets/snippets/pages/user/login.js" type="text/javascript"></script>
		<!--end::Page Snippets -->

		<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/js/validator/validation.js" type="text/javascript"></script>

		<script type="text/javascript">
			var site_url = '<?=site_url();?>';
		</script>
		<script type="text/javascript">
			
			 function login(){
			 	 
			 	 window.location = site_url+"signin/outlook";
			 }
		</script>
		
	</body>
	<!-- end::Body -->
</html>

<!-- @kiran@22082024 - Feature: Prevent DFOS from running on the Internet Explorer browser. -->
<script type="text/javascript">
	function checkIEbrowser(){
		const ua = window.navigator.userAgent;
		const msie = ua.indexOf('MSIE ');
		const trident = ua.indexOf('Trident/');
		if (msie > 0 || trident > 0) {
			//Internet - Explorer
			return true;
		} else if (ua.indexOf('Edge/') > 0) {
			//Edge
			return false;
		} else {
			//Crome
			return false;
		}
	}
	let isIE = checkIEbrowser();
	if(isIE){
		alert("Sorry, this website does not support Internet Explorer. Please use a modern browser like Google Chrome, Mozilla Firefox, or Microsoft Edge.");
		window.location.href = "https://www.google.com/chrome/"; // redirect to Chrome download page
	}
</script>
<!-- End -->

<!-- @kiran@23092024#usersessionlogout -->
<script type="text/javascript">
	$('.alert-success').delay(5000).fadeOut(500);
	$('.alert-danger').delay(5000).fadeOut(500);
</script>
<!-- end -->

<script>
   document.addEventListener("DOMContentLoaded", function() {
    const inputs = document.querySelectorAll('.otp-input-container .otp');

    if (inputs) {
        inputs.forEach((input) => {
            // Allow only numeric values
            input.addEventListener('keyup', function(e) {
                if (!/^\d*$/.test(input.value)) {
                    input.value = ''; // Clear the value if it's not numeric
                }

                // Move to next field when a digit is entered
                const nextInput = input.getAttribute('data-next');
                if (nextInput && input.value.length === 1) {
                    document.getElementById(nextInput).focus();
                }
            });

            input.addEventListener('keydown', function(e) {
                // Handle backspace event to move to previous field if current field is empty
                if (e.key === "Backspace" && input.value.length === 0) {
                    const prevInput = input.getAttribute('data-previous');
                    if (prevInput) {
                        document.getElementById(prevInput).focus();
                    }
                }
            });
        });
    } else {
        console.error('OTP input elements not found');
    }

    // Get OTP from all fields
    function getOtp() {
        let otp = '';
        document.querySelectorAll('.otp-input-container .otp').forEach(function(input) {
            otp += input.value;
        });
        return otp;
    }

    // Submit OTP on form submit
    document.getElementById('otp-form').addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        const otp = getOtp();
        console.log('OTP entered:', otp);

        // Now send the OTP value via an AJAX request or proceed with form submission
        var userEmail = $('#userEmail').val();
		var dataValue = document.getElementById('dataValue').value;
        //var dataValue = JSON.parse(dataValue);
		//var dataValue = 1;
        
        if (!otp || !userEmail) {
            alert('Enter details');
            return;
        }
//alert(otp);
        $.ajax({
            type: 'POST',
            url: '<?=site_url();?>api/v4/verify_otp',
            data: { 
                otp: otp, 
                userEmail: userEmail, 
                dataValue: dataValue,
                csrf_token: '<?=$this->security->get_csrf_hash();?>' 
            },
            success: function(response) {
                
                if (response.status == 'error') {
					$("#responseDiv").show();
					$("#responseDiv").html(response.message);
					$("#responseDiv").removeClass('alert-success').addClass('alert-danger'); 
                    $('.otp-input-container .otp').val('');
                } else { //console.log('Response:', response.redirect_url);
                    //window.location.href = '<?= site_url(); ?>admin/dashboard'; // Redirect on success
					window.location.href = response.redirect_url;
                }
            },
            error: function(xhr, status, error) { 
                //console.log('AJAX Error:', status, error);
				$("#responseDiv").show();
				$("#responseDiv").html("An error occurred while verifying the OTP. Please try again.");
				$("#responseDiv").removeClass('alert-success').addClass('alert-danger'); 
				$('.otp-input-container .otp').val('');
            }
        });
    });

    // Resend OTP logic
    document.getElementById('resendOtp').addEventListener('click', function() {
        var userEmail = $('#userEmail').val(); // Get user email
        
        if (!userEmail) {
            alert('Email is missing.');
            return;
        }

        $.ajax({
            type: 'POST',
            url: '<?=site_url();?>api/v4/send_otp',
            data: { 
                email: userEmail, 
                csrf_token: '<?=$this->security->get_csrf_hash();?>' 
            },
            success: function(response) {
                console.log('Response:', response);

                if (response.status === 'error') {
                    //alert(response.message); // Show error message
					$("#responseDiv").show();
					$("#responseDiv").html(response.message);
					$("#responseDiv").removeClass('alert-success').addClass('alert-danger'); 
                } else {
					$(".otp-input-container .otp").val("");//@mitesh@29102024
					$("#responseDiv").show();
					$("#responseDiv").html(response.message);
					$("#responseDiv").removeClass('alert-danger').addClass('alert-success'); 
                    //alert(response.message); // Show success message
                }
            },
            error: function(xhr, status, error) {
				$("#responseDiv").show();
				$("#responseDiv").html("An error occurred while verifying the OTP. Please try again.");
				$("#responseDiv").removeClass('alert-success').addClass('alert-danger'); 
                //console.log('AJAX Error:', status, error);
                //alert('An error occurred while resending the OTP. Please try again.');
            }
        });
    });
});

</script>