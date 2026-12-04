/*
 * Dandelion Admin v1.0 - Form Validation JS
 *
 * This file is part of Dandelion Admin, an Admin template build for sale at ThemeForest.
 * For questions, suggestions or support request, please mail me at maimairel@yahoo.com
 *
 * Development Started:
 * March 25, 2012
 *
 */

(function($) {
	$(document).ready(function(e) {
		
		if($.fn.validate) {

			$.validator.addMethod("pwcheck", function (value) {    
			    return /[\@\#\$\%\^\&\*\(\)\_\+\!]/.test(value) && /[a-z]/.test(value) && /[0-9]/.test(value) && /[A-Z]/.test(value)
			});

			$.validator.addMethod("notEqual", function(value, element, param) {
			 	return this.optional(element) || value != $(param).val();
			}, "This has to be different...");

			// Custom validation method for preventing special characters
			$.validator.addMethod("noSpecialChars", function(value, element) {
			    return /^[a-zA-Z0-9-_]+$/.test(value);
			}, "Special characters are not allowed.");
			
			$.validator.addMethod("noSpecialCharsExceptSpace", function(value, element) {
				return /^[a-zA-Z0-9-_ ]+$/.test(value); // Added a space inside the character set
			}, "Special characters are not allowed.");
			
			$("#resetPassform").validate({
				rules: {
					old_password: {
						required: true
					},
					password : {
						required : true,
	                    minlength : 10 //@gunjan@06112024 - Add 10 minimum length for password
	                },
	                confirm_password : {
						required : true,
	                    equalTo : "#password"
	                },
				},
				messages: {
					old_password: {
						required: "Please enter current password"
					},
					password: {
						required: "Please enter new password",
						minlength: "Password must be alteast 10 characters long" //@gunjan@06112024 - Add 10 minimum length for password
					},
					confirm_password: {
						required: "Please re-enter your new password",
						equalTo: 'Password and Confirm password does not match.',
					},
				},
				errorElement: 'div',
				errorPlacement: function (error, element) {
					if ($('#' + element.attr('name') + '-error-container').length) {
						$('#' + element.attr('name') + '-error-container').append(error);
						$(error).addClass("text-white relative w-full  mt-[5px] text-[12px] md:text-[14px] text-left");//@mitesh@01102024
					} else {
						// Default behavior if no specific container is found
						error.insertAfter(element);
					}
		        }
			});
			$("#forgotpassForm").validate({
				rules: {
					email: {
						required: true
					}
				},
				messages: {
					email: {
						required: "Please enter your email"
					}
				},
				errorElement: 'div',
				errorPlacement: function (error, element) {
					if ($('#' + element.attr('name') + '-error-container').length) {
						$('#' + element.attr('name') + '-error-container').append(error);
						$(error).addClass("text-white relative w-full md:w-[80%]  mt-[5px] text-[12px] md:text-[14px] text-left");//@mitesh@01102024
					} else {
						// Default behavior if no specific container is found
						error.insertAfter(element);
					}
		        }
			});
			$("#loginForm").validate({
				rules: {
					email: {
						required: true
					},
					password: {
						required: true
					}
				},
				messages: {
					email: {
						required: "Please enter your email"
					},
					password: {
						required: "Please enter your password"
					},
				},
				errorElement: 'div',
				errorPlacement: function (error, element) {
					if ($('#' + element.attr('name') + '-error-container').length) {
						$('#' + element.attr('name') + '-error-container').append(error);
						$(error).addClass("text-white relative w-full md:w-[80%]  mt-[5px] text-[12px] md:text-[14px] text-left");//@mitesh@01102024
					} else {
						// Default behavior if no specific container is found
						error.insertAfter(element);
					}
		        }
			});

			$.validator.addMethod("noSpecialCharsExceptSpace", function(value, element) {
				return /^[a-zA-Z0-9-_ ]+$/.test(value); // Added a space inside the character set
			}, "Special characters are not allowed.");

			$("#loginForm").validate();
			$("#submitQuestionForm").validate();

			setTimeout(function() {
				$('#emailContainer').show();
			}, 100); // Show after 500 ms

			$("#registerForm").validate({
				rules:{
					company_name : {
	                    required : true,
						noSpecialCharsExceptSpace:true,
						remote: {
							url: site_url+"admin/login/UserLoginController/checkCompanyAlready",
							data: {
								user_id: function () {
									return $('[name="company_id"]').val();
								},
								current_company_name: function () {
									return $('[name="company_name"]').attr('data-current'); //@maulik@03122024
								}
							},//@maulik@03122024
							type: "get"
						}
	                },
					firstname : {
	                    required : true,
						noSpecialCharsExceptSpace:true
	                },
					lastname : {
	                    required : true,
						noSpecialCharsExceptSpace:true
	                },
					password : {
						required : true,
	                    minlength : 10 //@gunjan@06112024 - Add 10 minimum length for password
	                },
	                rpassword : {
						required : true,
	                    equalTo : "#password"
	                },
	                email: {
						required: true,
						email:true,
						remote: {
							url: site_url+"admin/login/UserLoginController/checkEmailAlready",
							data: { 
								user_id: $('#user_id_id').val() , 
								company_id : typeof $('[name="company_id"]').val() !='undefined' ? $('[name="company_id"]').val() : 0,
								register_admin : typeof $('[name="register_admin"]').val() !='undefined' ? $('[name="register_admin"]').val() : 0 //@kiran@24042025-Improvement - New registration for company can use same email id also Admin
							}, //@kiran@26032025 - Company wise unique email 
							type: "get"
						}
					}
				},
				messages: {
					company_name: {
						required: "Please enter company name",
						remote:"This company name is already registerd with us."
					},
					firstname: {
						required: "Please enter first name"
					},
					lastname: {
						required: "Please enter last name"
					},
					password: {
						required: "Please enter your password",
						minlength: "Password must be alteast 10 characters long" //@gunjan@06112024 - Add 10 minimum length for password
					},
					rpassword: {
						required: "Please re-enter your password",
						equalTo: 'Password and Confirm password does not match.',
					},
					email:{
						required: "Please enter your email",
						remote:"This email already registerd with us. Please try with sign up with another email.",
					}
				},
				
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
					$(error).addClass("text-white relative w-full md:w-[80%]  mt-[5px] text-[12px] md:text-[14px] text-left");//@mitesh@01102024
		        },
			});

			$("#forgotpassForm").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#momInsert").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});

			$("#questionForm").validate({
				/*ignore: [],
				rules: {
				    'answer_option[]': {
				      	required:function(){
					      return $("input[name='answer_option[]']").filter(function(){
					        return $.trim($(this).val()).length > 2
					      }).length==0
					    }
				    }
				}*/

				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});

			$("#userInsert").validate({
				rules:{
	                email: {
						required: true,
						email:true,
						remote: {
							url: site_url+"admin/user/LoginController/checkUserEmailAlready",
							data: { user_id: $('#user_id_id').val() },
							type: "get"
						}
					},
					employee_id: {
						required: false,
						remote: {
							url: site_url+"admin/user/LoginController/checkEmployeeIdAlready",
							data: { user_id: $('#user_id_id').val() , emp_id_prefix: $('#emp_id_prefix').val() },
							type: "get"
						}
					}
				},
				messages: {

					email:{
						remote:"This email already registerd with us.please try with diffrent email.",
					},
					employee_id:{
						remote:"This employee id already exits",
					},
				},
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});

			$("#auditInsert").validate({
				ignore: false,
				invalidHandler: function(form, validator) {
				    $('html, body').animate({scrollTop: '0px'}, 300);
				    var auditerrorhtml = '<div role="alert" class="invalidMsgDiv m-alert m-alert--outline alert alert-danger alert-dismissible"><button aria-label="Close" class="close" data-dismiss="alert" type="button"></button><span class="invalidMsg">Please fill all checksheet question.</span></div>';
				    $(".auditError").html(auditerrorhtml);
				},
				submitHandler: function() { 

					/* check scoring value total*/
					var sum = 0;
			        $(".ex5").each(function() {
					    sum += parseInt($(this).val());
					});
					$(".scoringRadiovalue").each(function() {
					    sum += parseInt($(this).val());
					});
					
					if(sum > 0){

						var scoreconfirm = confirm("Your average score of this checksheet "+sum+".Would you like to continue or not?");
						
						if (scoreconfirm == true) {
						  	$("#loading_ajax").show(); 
						  	$("#scoringtotal").val(sum);
							form.submit(); 
						} else {
						  	return false;
						}
					}else{
						$("#loading_ajax").show(); 
						form.submit(); 
					}
					/* end */

					/* only form submit */
					//$("#loading_ajax").show(); 
					//form.submit();
					/* end */
				}
			});

			$("#videoTraining").validate({
				ignore: false,
				submitHandler: function() { $("#loading_ajax").show(); form.submit(); }
			});


			//Bhavesh
			jQuery.validator.addMethod("require_from_group", function (value, element, options) {
		        var numberRequired = options[0];
		        var selector = options[1];
		        var fields = $(selector, element.form);
		        var filled_fields = fields.filter(function () {
		            // it's more clear to compare with empty string
		            return $(this).val() != "";
		        });
		        var empty_fields = fields.not(filled_fields);
		        // we will mark only first empty field as invalid
		        if (filled_fields.length < numberRequired && empty_fields[0] == element) {
		            return false;
		        }
		        return true;
		        // {0} below is the 0th item in the options field
		    }, jQuery.validator.format("Please enter either email/ phone."));
			$("#useRegisterForm").validate({
				groups: {
		            names: "email phone"
		        },
				rules:{
					password : {
	                    //minlength : 5
	                },
	                rpassword : {
	                    equalTo : "#password"
	                },
	                email: {
						require_from_group:[1, ".groupChk"],
						email:true,
						remote: {
							url: site_url+"admin/user/LoginController/checkUserEmailAlready",
							data: { phone: $('#phone').val() },
							type: "get"
						}
					},
					phone: {
						require_from_group:[1, ".groupChk"],
						remote: {
							url: site_url+"admin/user/LoginController/checkUserEmailAlready",
							data: { email: $('#email').val() },
							type: "get"
						}
					}
				},
				messages: {
					rpassword: {
						equalTo: 'Please enter confirm password same as password.',
					},
					email:{
						remote:"This email already registerd with us.please try with diffrent email.",
					},
					phone:{
						remote:'This number is already registerd.'
					}
				},
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#plant_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#que_tag_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#dep_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#dept_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#gen_task_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#location_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#location_csv_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#site_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#com_dep_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#user_assigned_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			// setting module 
			$("#mod_plat_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#email_temp_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#mod_pref_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#group_mod_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#dyna_lab_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#shift_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});
			$("#notificaiton_form").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});

			$("#fvfAuditForm").validate({
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});

			$("#profileEditForm").validate({
				rules:{
					//@kiran@10042025 - email & emp edit removed profile
	                // email: {
					// 	required: true,
					// 	email:true,
					// 	remote: {
					// 		url: site_url+"admin/login/UserLoginController/checkEmailAlready",
					// 		data: { user_id: $('#user_id_id').val(), company_id: $('#company_id_id').val() },//@kiran@10042025
					// 		type: "get"
					// 	}
					// },
					// employee_id: {
					// 	required: false,
					// 	remote: {
					// 		url: site_url+"admin/user/LoginController/checkEmployeeIdAlready",
					// 		data: { user_id: $('#user_id_id').val(), emp_id_prefix: $('#emp_id_prefix').val() }, //@kiran@10042025
					// 		type: "get"
					// 	}
					// }
				},
				messages: {
					email:{
						remote:"This email already registerd with us.please try with diffrent email.",
					},
					employee_id:{
						remote:"This employee id already exits",
					},
				},
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                //error.insertAfter('.select2');
		                element.parent().append(error);
		            }else{
		            	error.insertAfter(element);
		            }
		        },
			});

			//@Nilesh@15102026## - Domain must include a dot and a real ending, so abc@xyz is rejected
			$.validator.addMethod("completeEmail", function(value, element) {
				if (this.optional(element)) {
					return true;
				}
				return /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test($.trim(value));
			}, "Enter a valid email.");

			//@Nilesh@15102026## - Joining date must be a real DD/MM/YYYY that is not in the future
			$.validator.addMethod("joiningDate", function(value, element) {
				if (this.optional(element)) {
					return true;
				}
				var match = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec($.trim(value));
				if (!match) {
					return false;
				}
				var day = parseInt(match[1], 10);
				var month = parseInt(match[2], 10);
				var year = parseInt(match[3], 10);
				var picked = new Date(year, month - 1, day);
				if (picked.getFullYear() !== year || picked.getMonth() !== month - 1 || picked.getDate() !== day) {
					return false;
				}
				var today = new Date();
				today.setHours(0, 0, 0, 0);
				picked.setHours(0, 0, 0, 0);
				return picked.getTime() <= today.getTime();
			}, "Enter a valid date of joining.");

			//@Nilesh@15102026## - Landline is optional; a value must be 8 to 12 digits
			$.validator.addMethod("landlineDigits", function(value, element) {
				if (this.optional(element)) {
					return true;
				}
				return /^[0-9]{8,12}$/.test($.trim(value));
			}, "Enter a landline number of 8 to 12 digits.");

			$("#userInsertNew").validate({
				rules:{
					firstname: {
						required: true,
						//@Nilesh@15102026## - Spaces alone are not a first name
						normalizer: function(value) {
							return $.trim(value);
						}
					},
	                email: {
						required: true,
						email: true,
						//@Nilesh@15102026## - Reject incomplete addresses such as abc@xyz
						completeEmail: true,
						normalizer: function(value) {
							return $.trim(value);
						}
					},
					password: {
						required: true
					},
					employee_id: {
			            required: true,
			            noSpecialChars: true
			        },
					//@Nilesh@15102026## - Still checked when the input type is changed away from number
					land_line_no1: {
						landlineDigits: true,
						minlength: 8,
						maxlength: 12,
						normalizer: function(value) {
							return $.trim(value);
						}
					},
					//@Nilesh@15102026## - Optional; a filled joining date must be today or earlier
					date_of_joining: {
						joiningDate: true,
						normalizer: function(value) {
							return $.trim(value);
						}
					}
				},
				messages: {
					firstname: {
						required: "First name is required."
					},
					email: {
						required: "Email is required.",
						email: "Enter a valid email.",
						completeEmail: "Enter a valid email."
					},
					password: {
						required: "Temporary password is required."
					},
					employee_id: {
						required: "Employee ID is required."
					},
					land_line_no1: {
						landlineDigits: "Enter a landline number of 8 to 12 digits.",
						minlength: "Land Line Number should be at least 8 digits.",
						maxlength: "Land Line Number should not be greater than 12 digits."
					},
					date_of_joining: {
						joiningDate: "Enter a valid date of joining."
					}
				},
				errorPlacement: function (error, element) {
		            if (element.hasClass('m-select2')){
		                element.parent().append(error);
		                return;
		            }
		            var inputGroup = element.closest('.input-group');
		            if (inputGroup.length) {
		            	error.insertAfter(inputGroup);
		            	return;
		            }
		            error.insertAfter(element);
		        },
			});

			bindLandlineDigits();
			if (!window.dfosFormGuardsBound) {
				window.dfosFormGuardsBound = true;
				bindInfraNameGuard();
				bindTrimTextGuard();
				bindShiftWindowGuard();
			}

		}
	});

	function bindLandlineDigits() {
		var landline = document.getElementById('LandLineNo1');
		if (!landline || landline.getAttribute('data-digits-bound') === '1') {
			return;
		}
		landline.setAttribute('data-digits-bound', '1');
		keepLandlineDigits(landline);
		landline.addEventListener('input', function () {
			keepLandlineDigits(landline);
		});
	}

	function keepLandlineDigits(input) {
		var digits = String(input.value || '').replace(/\D/g, '').slice(0, 12);
		if (input.value !== digits) {
			input.value = digits;
		}
	}

	function bindInfraNameGuard() {
		var nameMax = 100;

		function infraLabel(input) {
			return input.getAttribute('data-infra-label') || 'Name';
		}

		function infraMessage(input, value) {
			var label = infraLabel(input);
			if (value === '') {
				return label + ' cannot contain only spaces.';
			}
			if (value.length > nameMax) {
				return label + ' cannot be longer than ' + nameMax + ' characters.';
			}
			return '';
		}

		function showInfraError(form, text) {
			var error = form.querySelector('.infra-name-error');
			if (!error) {
				return;
			}
			error.textContent = text;
			error.style.display = text === '' ? 'none' : 'block';
		}

		document.addEventListener('submit', function (event) {
			var form = event.target;
			var input;
			var value;
			var message;
			if (!form || form.getAttribute('data-infra-name') !== '1') {
				return;
			}
			input = form.querySelector('[data-infra-field="1"]');
			if (!input) {
				return;
			}
			value = String(input.value || '').trim();
			input.value = value;
			message = infraMessage(input, value);
			showInfraError(form, message);
			if (message === '') {
				return;
			}
			event.preventDefault();
			event.stopPropagation();
		}, true);

		document.addEventListener('input', function (event) {
			var input = event.target;
			if (!input || input.getAttribute('data-infra-field') !== '1' || !input.form) {
				return;
			}
			if (infraMessage(input, String(input.value || '').trim()) === '') {
				showInfraError(input.form, '');
			}
		}, true);
	}

	function bindTrimTextGuard() {
		function trimLabel(input) {
			var explicit = input.getAttribute('data-trim-label');
			var placeholder;
			if (explicit) {
				return explicit;
			}
			placeholder = input.getAttribute('placeholder') || 'Name';
			return placeholder.replace(/\.\.\.$/, '').trim() || 'Name';
		}

		function matchesPrefix(name, prefixes) {
			var index;
			for (index = 0; index < prefixes.length; index++) {
				if (prefixes[index] !== '' && name.indexOf(prefixes[index]) === 0) {
					return true;
				}
			}
			return false;
		}

		function trimFields(form) {
			var prefixes = (form.getAttribute('data-trim-fields') || '').split(',');
			var inputs = form.querySelectorAll('input[type="text"]');
			var found = [];
			var index;
			for (index = 0; index < prefixes.length; index++) {
				prefixes[index] = prefixes[index].trim();
			}
			for (index = 0; index < inputs.length; index++) {
				if (matchesPrefix(inputs[index].name || '', prefixes)) {
					found.push(inputs[index]);
				}
			}
			return found;
		}

		function showTrimError(input, message) {
			var error = input.parentNode.querySelector('.js-trim-error');
			if (!error) {
				error = document.createElement('p');
				error.className = 'js-trim-error error';
				input.parentNode.appendChild(error);
			}
			error.textContent = message;
			if (message === '') {
				input.classList.remove('error');
				return;
			}
			input.classList.add('error');
		}

		function mappingSignature(form, rowKey) {
			var nameInput = form.querySelector('[name="model_name[' + rowKey + ']"]');
			var partInput = form.querySelector('[name="part_no[' + rowKey + ']"]');
			var locationInput = form.querySelector('[name="location_id[' + rowKey + ']"]');
			var name = nameInput ? String(nameInput.value || '').trim().toLowerCase() : '';
			var part = partInput ? String(partInput.value || '').trim().toLowerCase() : '';
			var location = locationInput ? String(locationInput.value || '').trim() : '';
			return name + '|' + part + '|' + location;
		}

		function mappingDuplicate(form) {
			var names = form.querySelectorAll('input[name^="model_name"]');
			var seen = {};
			var index;
			var match;
			var signature;
			var message = 'This model, part number, and resource mapping already exists.';
			for (index = 0; index < names.length; index++) {
				match = /\[([^\]]+)\]/.exec(names[index].name || '');
				if (!match) {
					continue;
				}
				signature = mappingSignature(form, match[1]);
				if (seen[signature]) {
					showTrimError(names[index], message);
					return true;
				}
				seen[signature] = true;
				showTrimError(names[index], '');
			}
			return false;
		}

		document.addEventListener('submit', function (event) {
			var form = event.target;
			var fields;
			var index;
			var value;
			var message;
			var invalid = false;
			if (!form || !form.getAttribute('data-trim-fields')) {
				return;
			}
			fields = trimFields(form);
			for (index = 0; index < fields.length; index++) {
				value = String(fields[index].value || '').trim();
				fields[index].value = value;
				message = value === '' ? trimLabel(fields[index]) + ' cannot contain only spaces.' : '';
				showTrimError(fields[index], message);
				if (message !== '') {
					invalid = true;
				}
			}
			if (invalid) {
				event.preventDefault();
				event.stopPropagation();
				return;
			}
			if (form.getAttribute('data-unique-mapping') === '1' && mappingDuplicate(form)) {
				event.preventDefault();
				event.stopPropagation();
			}
		}, true);
	}

	function bindShiftWindowGuard() {
		var daySeconds = 86400;

		function clockSeconds(value) {
			var parts = String(value || '').split(':');
			var hour = parseInt(parts[0], 10);
			var minute = parseInt(parts[1], 10);
			var second = parseInt(parts[2], 10);
			if (isNaN(hour) || isNaN(minute) || isNaN(second)) {
				return null;
			}
			if (hour < 0 || hour > 23 || minute < 0 || minute > 59 || second < 0 || second > 59) {
				return null;
			}
			return (hour * 3600) + (minute * 60) + second;
		}

		function shiftRange(startTime, endTime, startDay, endDay) {
			var start = clockSeconds(startTime);
			var end = clockSeconds(endTime);
			if (start === null || end === null) {
				return null;
			}
			if (String(startDay) === '1') {
				start += daySeconds;
			}
			if (String(endDay) === '1') {
				end += daySeconds;
			}
			if (end <= start) {
				end += daySeconds;
			}
			return [start, end];
		}

		function rangesOverlap(startA, endA, startB, endB) {
			return startA < endB && startB < endA;
		}

		function windowsOverlap(left, right) {
			return rangesOverlap(left[0], left[1], right[0], right[1])
				|| rangesOverlap(left[0], left[1], right[0] + daySeconds, right[1] + daySeconds)
				|| rangesOverlap(left[0] + daySeconds, left[1] + daySeconds, right[0], right[1]);
		}

		function dayList(value) {
			var days = [];
			var parts;
			var index;
			var day;
			if (!value) {
				return days;
			}
			parts = String(value).split(',');
			for (index = 0; index < parts.length; index++) {
				day = parts[index].trim();
				if (day !== '') {
					days.push(day);
				}
			}
			return days;
		}

		function normalizedShiftName(value) {
			return $.trim(String(value || '')).toLowerCase();
		}

		function duplicateShiftName(rows, name, currentId) {
			var index;
			var other;
			if (name === '') {
				return false;
			}
			for (index = 0; index < rows.length; index++) {
				if (currentId !== '' && String(rows[index].shift_id) === currentId) {
					continue;
				}
				other = normalizedShiftName(rows[index].shift_name);
				if (other !== '' && other === name) {
					return true;
				}
			}
			return false;
		}

		function daysOverlap(left, right) {
			var index;
			if (left.length === 0 || right.length === 0) {
				return true;
			}
			for (index = 0; index < left.length; index++) {
				if (right.indexOf(left[index]) !== -1) {
					return true;
				}
			}
			return false;
		}

		window.dtShiftSubmitError = function (form) {
			var $form = form && form.jquery ? form : $(form);
			var node = $form.get(0);
			var days = [];
			var startTime;
			var endTime;
			var startDay;
			var endDay;
			var nextRange;
			var currentId;
			var rows;
			var index;
			var otherRange;
			var raw;
			var parsed;
			if (!node) {
				return '';
			}
			currentId = String($form.find('[name="shift_id"]').val() || '');
			raw = node.getAttribute('data-existing-shifts') || '[]';
			try {
				parsed = JSON.parse(raw);
				rows = Array.isArray(parsed) ? parsed : [];
			} catch (ignore) {
				rows = [];
			}
			if (duplicateShiftName(rows, normalizedShiftName($form.find('[name="shift_name"]').val()), currentId)) {
				return 'This shift name already exists.';
			}
			$form.find('input[name="working_days[]"]:checked').each(function () {
				days.push($(this).val());
			});
			if (days.length === 0) {
				return 'Select at least one working day.';
			}
			startTime = $.trim($form.find('[name="start_time"]').val());
			endTime = $.trim($form.find('[name="end_time"]').val());
			startDay = $form.find('[name="start_day_status"]').val();
			endDay = $form.find('[name="end_day_status"]').val();
			if (startTime === '' || endTime === '') {
				return '';
			}
			nextRange = shiftRange(startTime, endTime, startDay, endDay);
			if (!nextRange) {
				return 'Enter a valid start and end time.';
			}
			for (index = 0; index < rows.length; index++) {
				if (currentId !== '' && String(rows[index].shift_id) === currentId) {
					continue;
				}
				if (!daysOverlap(days, dayList(rows[index].working_days))) {
					continue;
				}
				otherRange = shiftRange(rows[index].start_time, rows[index].end_time, rows[index].start_day, rows[index].end_day);
				if (otherRange && windowsOverlap(nextRange, otherRange)) {
					return 'This shift overlaps an existing shift. No time is left in this window.';
				}
			}
			return '';
		};
	}
}) (jQuery);
