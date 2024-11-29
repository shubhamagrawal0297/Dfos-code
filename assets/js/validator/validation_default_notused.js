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

			// $.validator.addMethod("loginRegex", function(value, element) {
			// 		return this.optional(element) || /^[a-z0-9\-\s]+$/i.test(value);
			// 	}, "Must contain only letters, numbers, or dashes.");

			$.validator.addMethod("pwcheck", function (value) {    
			    return /[\@\#\$\%\^\&\*\(\)\_\+\!]/.test(value) && /[a-z]/.test(value) && /[0-9]/.test(value) && /[A-Z]/.test(value)
			});

			$.validator.addMethod("content_url_check", function (value,element) {
				//this.optional(element) //for not requied
			    return this.optional(element) ||  /^(http:\/\/www\.|https:\/\/www\.|http:\/\/|https:\/\/)?[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/i.test(value);
			}, validaton_url);

			$.validator.addMethod("content_media_url_check", function (value,element) {
			    return this.optional(element) ||  /^https:\/\/(?:www\.)?youtube.com\/watch\?(?=[^?]*v=\w+)(?:[^\s?]+)?$/i.test(value);
			}, validaton_youtube_url);

			$.validator.addMethod("notEqual", function(value, element, param) {
			 	return this.optional(element) || value != $(param).val();
			}, "This has to be different...");

			$.validator.addMethod("latLong_regexp", function (value,element) {
			    return this.optional(element) ||  /^(\+|-)?(?:90(?:(?:\.0{2,10})?)|(?:[0-9]|[1-8][0-9])(?:(?:\.[0-9]{2,10})?))$/i.test(value);
			}, validaton_latlong);

			//var beacon_id = $('#beacon_id_id').val();

			$("#BeaconForm").validate({
				rules: {
					beacon_name: {
						required: true,
						remote: {
							url: "checkBeaconNameUnique",
							type: "get",
							data: {
					          beacon_id: function() {
					            return $( "#beacon_id_id" ).val();
					          }
					        }
						}
					},
					beacon_major: {
						required: true,
						remote: {
							url: "checkBeaconMajorUnique",
							type: "get",
							data: {
					          beacon_id: function() {
					            return $( "#beacon_id_id" ).val();
					          }
					        }
						}
					},
					beacon_minor: {
						required: true,
						remote: {
							url: "checkBeaconMinorUnique",
							type: "get",
							data: {
					          beacon_id: function() {
					            return $( "#beacon_id_id" ).val();
					          }
					        }
						}
					},
					beacon_identifier:{
						required: true,
						remote: {
							url: "checkBeaconIdentifierUnique",
							type: "get",
							data: {
					          beacon_id: function() {
					            return $( "#beacon_id_id" ).val();
					          }
					        }
						}
					}
				},
				
				/*messages: {
					beacon_name: {
						required: 'Please fill out this field',
						remote: 'This name is already exist'
					},
					beacon_major: {
						required: 'Please fill out this field',
						remote: 'This major id is already exist',
						maxlength: 'Major value not more 5 digits',
					},
					beacon_minor: {
						required: 'Please fill out this field',
						remote: 'This minor id is already exist',
						maxlength: 'Minor value not more 5 digits',
					},
					beacon_identifier: {
						required: 'Please fill out this field',
						remote: 'This identifier is already exist',
					},
				},*/
				submitHandler: function (form) {
			        form.submit();
			    }
			});

			$("#CampaignForm").validate({

				rules: {
					min_age: {
						maxlength: 2,
					},
					max_age: {
						maxlength: 2,
					},
					camp_geofence_radius:{
						min:50,
						remote: {
							url: "checkGeofenceMaxRadius",
							type: "get"
						}
					}
				},
				submitHandler: function (form) {
			        form.submit();
			    }
			});

			$("#ContentForm").validate({

				rules: {
					content_url: {
						content_url_check: true,
					},
					content_media_url: {
						content_media_url_check: true,
					}
				},
				submitHandler: function (form) {
			        form.submit();
			    }
			});
			
			$("#forgot_pass_form").validate({
				
				rules: {
					email: {
						required: true,
						email:true,
						remote: {
							url: "user/forget/checkEmailExits",
							type: "get"
						}
					}
				},
				submitHandler: function (form) {
			        form.submit();
			    }
			});

			$("#storeOwnerAdd").validate({
				
				rules: {
					email: {
						required: true,
						email:true,
						remote: {
							url: "checkEmailUnique",
							type: "get",
							data: {
					          user_id: function() {
					            return $( "#user_id_id" ).val();
					          }
					        }
						}
					}
				},
				submitHandler: function (form) {
			        form.submit();
			    }
			});

			$("#StoreForm").validate({
				
				rules: {
					store_latitude: {
						latLong_regexp: true,
					},
					store_longitude: {
						latLong_regexp: true,
					}
				},
				submitHandler: function (form) {
			        form.submit();
			    }
			});

			$("#notification_form").validate({
			});

			$("#fakecount_form").validate({
			});

		}
	});
}) (jQuery);
