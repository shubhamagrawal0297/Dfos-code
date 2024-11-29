function replaceUrlVariables(url, variables) {
	for (var key in variables) {
		if (variables.hasOwnProperty(key)) {
			var pattern = new RegExp('{' + key + '}', 'g');
			url = url.replace(pattern, variables[key]);
		}
	}
	return url;
}

function replaceDynamicVariable(data){
    // var buttons = document.querySelectorAll('a[href*="{module_id}"], a[href*="{form_id}"], a[href*="{audit_id}"], a[href*="{nc_id}"]');
    var buttons = document.querySelectorAll('a[href*="{module_id}"], a[href*="{form_id}"], a[href*="{audit_id}"], a[href*="{nc_id}"], a[href*="{section_id}"], a[data-url*="{module_id}"], a[data-url*="{form_id}"], a[data-url*="{audit_id}"], a[data-url*="{nc_id}"], a[data-url*="{section_id}"]');
	var variables = {
		'module_id': data.module_id,
		'form_id': data.form_id,
		'audit_id': data.audit_id,
		'nc_id': data.nc_id,
		'section_id': data.section_id
	};

	// buttons.forEach(function(button) {
	// 	var href = button.getAttribute('href');
	// 	href = replaceUrlVariables(href, variables);
	// 	button.setAttribute('href', href);
	// });
	buttons.forEach(function(button) {
		var href = button.getAttribute('href');
		var dataUrl = button.getAttribute('data-url');

		if (href) {
			href = replaceUrlVariables(href, variables);
			button.setAttribute('href', href);
		}

		if (dataUrl) {
			dataUrl = replaceUrlVariables(dataUrl, variables);
			button.setAttribute('data-url', dataUrl);
		}
	});
}

// #M0307@maulik@03072024 - function for calling api
// @maulik@03102024 - show dynamic msg in popup
// @maulik@24102024 - refresh page after click on ok button in popup
function callAPI(url){ // with new sweeet alert js
	$.ajax({
		url: url,
		type: 'GET',
		success: function(response) {
			if(response.status == "Error"){
				Swal.fire({
					title: "Error!",
					text: response.message,
					icon: "error"
				}).then(() => {
					location.reload();
				});
			} else {
				Swal.fire({
					title: "Success!",
					text: response.message,
					icon: "success"
				}).then(() => {
					location.reload();
				});
			}
			
		},
		error: function(xhr, status, error) {
			Swal.fire({
				title: "Error!",
				text: xhr.responseJSON.message,
				icon: "error"
			}).then(() => {
				location.reload();
			});
		}
	});
}

// #M0307@maulik@03072024 - function for calling api
// function callAPI(url){ // with old sweeet alert js
// 	$.ajax({
// 		url: url,
// 		type: 'GET',
// 		success: function() {
// 			swal({
// 				title: "Success!",
// 				icon: "success"
// 			}).then(() => {
// 				location.reload();
// 			});
// 		},
// 		error: function(xhr, status, error) {
// 			swal({
// 				title: "Error!",
// 				text: xhr.responseJSON.message,
// 				icon: "error"
// 			});
// 		}
// 	});
// }


//@kiran@05072024#botforbutton
// @maulik@03102024 - show dynamic msg in popup
// @maulik@24102024 - refresh page after click on ok button in popup
$(".botApibutton").click(function(e){
	let id = $(this).attr('data-id');
	if(!id)return false;
	$.ajax({
		url: `${site_url}api/v3/bot-button/api-call`,
		data:{id:id},
		type: 'GET',
		success: function(response) {
			Swal.fire({
				title: "Success!",
				text: response.message,
				icon: "success"
			}).then(() => {
				location.reload();
			});
		},
		error: function(xhr, status, error) {
			Swal.fire({
				title: "Error!",
				text: xhr.responseJSON.message,
				icon: "error"
			}).then(() => {
				location.reload();
			});
		}
	});
});