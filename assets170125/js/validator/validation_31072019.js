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

			$("#loginForm").validate({
			});

			$("#registerForm").validate({
				rules:{
					password : {
	                    //minlength : 5
	                },
	                rpassword : {
	                    equalTo : "#password"
	                },
	                email: {
						required: true,
						email:true,
						remote: {
							url: site_url+"admin/CompanyController/checkEmailAlready",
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
					}
				}
			});

			$("#forgotpassForm").validate({
			});
			$("#momInsert").validate({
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
			});

			$("#userInsert").validate({
				rules:{
	                email: {
						required: true,
						email:true,
						remote: {
							url: site_url+"admin/UserController/checkEmailAlready",
							data: { user_id: $('#user_id_id').val() },
							type: "get"
						}
					},
					employee_id: {
						required: true,
						remote: {
							url: site_url+"admin/UserController/checkEmployeeIdAlready",
							data: { user_id: $('#user_id_id').val() },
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
				}
			});

			$("#auditInsert").validate({
				ignore: false,
				invalidHandler: function(form, validator) {
				    $('html, body').animate({scrollTop: '0px'}, 300);
				    var auditerrorhtml = '<div role="alert" class="invalidMsgDiv m-alert m-alert--outline alert alert-danger alert-dismissible"><button aria-label="Close" class="close" data-dismiss="alert" type="button"></button><span class="invalidMsg">Please fill all checksheet question.</span></div>';
				    $(".auditError").html(auditerrorhtml);
				},
				submitHandler: function() { $("#loading_ajax").show(); form.submit(); }
			});

			$("#videoTraining").validate({
				ignore: false,
				submitHandler: function() { $("#loading_ajax").show(); form.submit(); }
			});

		}
	});
}) (jQuery);
