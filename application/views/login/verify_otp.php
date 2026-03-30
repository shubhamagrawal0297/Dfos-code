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
	<?php $this->load->view('login/ui_head.php', ['login_logo' => $login_logo]) ?>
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

<body class="font-poppins md:overflow-hidden bg-[#1e3e9e] md:bg-white">
	<div class="block md:grid md:grid-cols-2 gap-4">
		<div class="hidden md:flex flex-col items-center justify-center min-h-screen bg-white text-center pt-[40px]">
			<div class="flex justify-center">
				<img src="<?= getPageLogo(); ?>" alt="" class="w-[60%]" />
			</div>
			<!-- <div class="flex justify-center text-[14px] lg:text-[20px] 2xl:text-[20px] text-[#1e3e9e] font-medium mt-[31px]">
				<p class="w-[100%] text-center">
					<?= LOGIN_PAGE_TEXT ?>
				</p>
			</div> -->
			<div class="mt-[40px] flex justify-center">
				<img
					src="<?= site_url(); ?>assets/login/media/side_image.svg"
					alt=""
					class="w-[75%]" />
			</div>
		</div>
		<div class="bg-[#1e3e9e] min-h-screen flex items-center justify-center">
			<div class="w-full md:w-full max-w-[500px] mx-auto">
				<div class="flex justify-center md:hidden pt-[20px] pb-[30px]">
					<img
						src="<?= getMobilePageLogo(); ?>"
						alt=""
						class="h-[70px]" />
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

				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/loginAction" method="post" id="otp-form" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="email" id="userEmail" value="<?= $otp_userEmail ?>" />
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

<!-- @kiran@27022026#newvapt2026 #verifyotp -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const inputs = document.querySelectorAll('.otp-input-container .otp');

    /* ================= OTP INPUT LOGIC ================= */

    if (inputs.length > 0) {
        inputs.forEach((input) => {

            // Allow only numbers & move to next
            input.addEventListener('keyup', function (e) {

                if (!/^\d*$/.test(input.value)) {
                    input.value = '';
                }

                const nextInput = input.getAttribute('data-next');
                if (nextInput && input.value.length === 1) {
                    document.getElementById(nextInput).focus();
                }
            });

            // Move to previous on backspace
            input.addEventListener('keydown', function (e) {
                if (e.key === "Backspace" && input.value.length === 0) {
                    const prevInput = input.getAttribute('data-previous');
                    if (prevInput) {
                        document.getElementById(prevInput).focus();
                    }
                }
            });
        });
    }

    function getOtp() {
        let otp = '';
        document.querySelectorAll('.otp-input-container .otp').forEach(function (input) {
            otp += input.value;
        });
        return otp;
    }

    function showMessage(message, type = 'danger') {
        $("#responseDiv").show();
        $("#responseDiv").html(message);
        $("#responseDiv")
            .removeClass('alert-success alert-danger')
            .addClass('alert-' + type);
    }

    function getErrorMessage(xhr, defaultMessage) {
        if (xhr.responseJSON && xhr.responseJSON.message) {
            return xhr.responseJSON.message;
        }
        return defaultMessage;
    }

    /* ================= VERIFY OTP ================= */

    document.getElementById('otp-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const otp = getOtp();
        var userEmail = $('#userEmail').val();
        var dataValue = document.getElementById('dataValue').value;

        if (!otp || !userEmail) {
            $(".error-msg").text('Please enter OTP');
            setTimeout(function () {
                $(".error-msg").text('');
            }, 3000);
            return;
        }

        $("#loading_ajax").show();

        $.ajax({
            type: 'POST',
            url: '<?= site_url(); ?>api/v4/verify_otp',
            data: {
                otp: otp,
                userEmail: userEmail,
                dataValue: dataValue,
                is_web: 1,
                csrf_token: '<?= $this->security->get_csrf_hash(); ?>'
            },
            success: function (response) {

                $("#loading_ajax").hide();

                if (response.status === 'error') {
                    showMessage(response.message, 'danger');
                    $('.otp-input-container .otp').val('');
                } else {
                    window.location.href = response.redirect_url;
                }
            },
            error: function (xhr) {

                $("#loading_ajax").hide();

                var message = getErrorMessage(xhr, "Something went wrong. Please try again.");
                showMessage(message, 'danger');
                $('.otp-input-container .otp').val('');
            }
        });
    });

    /* ================= RESEND OTP ================= */

    document.getElementById('resendOtp').addEventListener('click', function () {

        var userEmail = $('#userEmail').val();

        $("#loading_ajax").show();

        $.ajax({
            type: 'POST',
            url: '<?= site_url(); ?>api/v4/send_otp',
            data: {
                email_encrypted: userEmail,
                csrf_token: '<?= $this->security->get_csrf_hash(); ?>'
            },
            success: function (response) {

                $("#loading_ajax").hide();

                if (response.status === 'error') {
                    showMessage(response.message, 'danger');
                } else {
                    $(".otp-input-container .otp").val('');
                    showMessage(response.message, 'success');
                }
            },
            error: function (xhr) {

                $("#loading_ajax").hide();

                var message = getErrorMessage(xhr, "An error occurred while resending the OTP. Please try again.");
                showMessage(message, 'danger');
            }
        });
    });

});
</script>