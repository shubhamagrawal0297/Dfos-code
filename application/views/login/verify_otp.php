<?php
$array_logo = array("login_logo" => "yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$login_logo = $logo_data['login_logo'];
?>
<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->

<head>
	<meta charset="utf-8" />
	<title>
		<?= APP_TITLE; ?> | Verify OTP
	</title>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta http-equiv="Cache-Control" content="no-cache" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Fully Featured Audit based Web Application.">
	<link rel="stylesheet" href="<?= site_url(); ?>assets/login/css/style.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link
		href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap"
		rel="stylesheet" />
	<link
		href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
		rel="stylesheet"
		integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
		crossorigin="anonymous" />
	<script
		src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
		crossorigin="anonymous"></script>
	<script src="https://cdn.tailwindcss.com"></script>
	<script src="<?= site_url(); ?>assets/login/js/TailwindCss.js"></script>
	<link rel="shortcut icon" href="<?= $login_logo; ?>" type="image/x-icon" />
	<style type="text/css">
		.m-login.m-login--1 .m-login__wrapper {
			/*padding: 5% 10rem 2rem 2rem;*/
			padding: 10%;
		}

		.m-login.m-login--1 .m-login__aside {
			width: 40%;
		}

		.m-login.m-login--1 .m-login__aside {
			padding: 0;
		}

		.otp-input-container {
			display: flex;
			justify-content: center;
			gap: 10px;
			/* Adjust spacing between inputs */
			/* flex-wrap: wrap; */
			/* Allows inputs to wrap on smaller screens */
		}

		.otp-input-container .otp {
			width: 13%;
			/* Default width for the input fields */
			height: 40px;
			font-size: 20px;
		}

		@media (min-width: 768px) {
			.otp-input-container .otp {
				width: 50px;
				/* Slightly increase width on larger screens */
				height: 50px;
			}
		}

		@media (min-width: 1024px) {
			.otp-input-container .otp {
				width: 100%;
				/* Adjust for larger screens */
				height: 55px;
			}
		}
	</style>
</head>
<!-- end::Head -->

<body class="font-poppins md:overflow-hidden bg-[#002147] md:bg-white">
	<div class="block md:grid md:grid-cols-2 gap-4">
		<div class="hidden md:flex flex-col items-center justify-center min-h-screen bg-white text-center pt-[40px]">
			<div class="flex justify-center">
				<img src="<?= site_url(); ?>assets/login/media/DFOS_Full.svg" alt="" class="w-[60%]" />
			</div>
			<div class="flex justify-center text-[14px] lg:text-[20px] 2xl:text-[20px] text-[#002147] font-medium mt-[31px]">
				<p class="w-[100%] text-center">
					<?= LOGIN_PAGE_TEXT ?>
				</p>
			</div>
			<div class="mt-[40px] flex justify-center">
				<img
					src="<?= site_url(); ?>assets/login/media/side_image.svg"
					alt=""
					class="w-[75%]" />
			</div>
		</div>
		<div class="bg-[#002147] min-h-screen flex items-center justify-center">
			<div class="w-full md:w-full max-w-[500px] mx-auto">
				<div class="flex justify-center md:hidden pt-[20px]">
					<img
						src="<?= $login_logo; ?>"
						alt=""
						class="w-[70px] h-[70px]" />
				</div>
				<div class="text-white text-center pt-[0px] md:pt-[30px]">
					<p class="font-ubuntu text-[30px] lg:text-[40px] 2xl:text-[50px] font-medium">
						Enter the One-Time Password (OTP)
					</p>
					<p class="font-medium text-[14px] mt-[10px] md:mt-[20px] lg:text-[18px] 2xl:text-[24px]">
						We have sent an OTP to your register email address.
					</p>
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>

				<div class="" id="responseDiv" style="margin-top: 15px; padding: 5px; text-align: center; font-size: 16px; display: none;"></div>
				<?php //print_r($otp_userData);
				// Encryption key and IV (use a secure, random key in production)
				//$key = bin2hex(random_bytes(32)); // 16, 24, or 32 bytes for AES-128, AES-192, AES-256
				// $key = '07df08a974f8abf0ee3d9b0b067e719bfb9457feee73563f4197281676dcb42e';
				// $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));

				// // Convert $otp_userData to JSON format
				// $dataToEncrypt = json_encode($otp_userData);

				// // Encrypt the data
				// $encryptedData = openssl_encrypt($dataToEncrypt, 'aes-256-cbc', $key, 0, $iv);

				// // Encode both the encrypted data and the IV in base64 to send them in a URL-friendly way
				// $encryptedPayload = base64_encode($encryptedData . '::' . $iv);
				// Pass $encryptedPayload to your HTML or AJAX request

				// $emailToEncrypt = $otp_userData->email;
				// $encryptedEmail = openssl_encrypt($emailToEncrypt, 'aes-256-cbc', $key, 0, $iv);
				// $encryptedEmailPayload = base64_encode($encryptedEmail . '::' . $iv);
				?>

				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/loginAction" method="post" id="otp-form" novalidate>
					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<input type="hidden" name="email" id="userEmail" value="<?= $otp_userEmail ?>" />
					<!-- <input type="text" name="email" id="userEmail" value="<?= htmlspecialchars($otp_userEmail); ?>" /> -->
					<input type="hidden" name="dataValue" id="dataValue" value="<?= !empty($otp_userData) ? htmlspecialchars($otp_userData) : ''; ?>" />
					<div class="md:px-[20px] px-[10px] pt-[20px] md:pt-[40px]">
						<div class="relative md:w-4/5 mx-auto">
							<div class="pt-[20px] md:pt-[40px]">
								<div class="relative mx-auto">
									<div class="otp-input-container">
										<input class="text-center form-control otp m-input" type="text" id="digit-1" name="digit-1" data-next="digit-2" maxlength="1" autocomplete="off" />
										<input class="text-center form-control otp m-input" type="text" id="digit-2" name="digit-2" data-next="digit-3" data-previous="digit-1" maxlength="1" autocomplete="off" />
										<input class="text-center form-control otp m-input" type="text" id="digit-3" name="digit-3" data-next="digit-4" data-previous="digit-2" maxlength="1" autocomplete="off" />
										<input class="text-center form-control otp m-input" type="text" id="digit-4" name="digit-4" data-next="digit-5" data-previous="digit-3" maxlength="1" autocomplete="off" />
										<input class="text-center form-control otp m-input" type="text" id="digit-5" name="digit-5" data-next="digit-6" data-previous="digit-4" maxlength="1" autocomplete="off" />
										<input class="text-center form-control otp m-input" type="text" id="digit-6" name="digit-6" data-previous="digit-5" maxlength="1" />
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="flex justify-between items-center text-center text-white w-full md:w-4/5 mx-auto px-8 lg:px-16 gap-x-4 mt-2 text-[14px] error-msg"></div>
					<div
						class="flex justify-between items-center text-white w-full mx-auto px-8 lg:px-16 gap-x-4">
						<button type="submit" class="btn btn-light w-1/2 h-10 font-semibold text-[#0459BE] text-sm lg:text-base 2xl:text-lg uppercase mt-5">
							Verify OTP
						</button>
						<button type="button" class="btn btn-light w-1/2 h-10 font-semibold text-[#0459BE] text-sm lg:text-base 2xl:text-lg uppercase mt-5" id="resendOtp">
							Resend OTP
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<script src="<?= site_url(); ?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
	<script src="<?= site_url(); ?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
	<script src="<?= site_url(); ?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
	<script src="<?= site_url(); ?>assets/js/validator/validation.js" type="text/javascript"></script>
</body>
<!-- end::Body -->

</html>
<!-- @kiran@22082024 - Feature: Prevent DFOS from running on the Internet Explorer browser. -->
<script type="text/javascript">
	var site_url = '<?= site_url(); ?>';
</script>
<script>
	$(document).ready(function() {
		$('#togglePassword').click(function() {
			const passwordField = $('#password');
			const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
			passwordField.attr('type', type);
			// Toggle the eye icon
			//$(this).toggleClass('fa-eye fa-eye-slash');
		});
	});
</script>
<script type="text/javascript">
	function checkIEbrowser() {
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
	if (isIE) {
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
				$(".error-msg").text('Please enter OTP');

				setTimeout(function() {
					$(".error-msg").text(''); // Clear the message after 3 seconds
				}, 3000);
				return;
			}
			//alert(otp);
			$.ajax({
				type: 'POST',
				url: '<?= site_url(); ?>api/v4/verify_otp',
				data: {
					otp: otp,
					userEmail: userEmail,
					dataValue: dataValue,
					csrf_token: '<?= $this->security->get_csrf_hash(); ?>'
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
			//var encryptedEmail = $('#userEmail').val(); // Get encrypted email
			// if (!userEmail) {
			//     alert('Email is missing.');
			//     return;
			// }

			$.ajax({
				type: 'POST',
				url: '<?= site_url(); ?>api/v4/send_otp',
				data: {
					email_encrypted: userEmail,
					csrf_token: '<?= $this->security->get_csrf_hash(); ?>'
				},
				success: function(response) {
					console.log('Response:', response);

					if (response.status === 'error') {
						//alert(response.message); // Show error message
						$("#responseDiv").show();
						$("#responseDiv").html(response.message);
						$("#responseDiv").removeClass('alert-success').addClass('alert-danger');
					} else {
						$(".otp-input-container .otp").val(""); //@mitesh@29102024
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
<?php //die;
?>