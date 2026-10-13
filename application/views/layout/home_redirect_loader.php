<?php
$safe_redirect_url = isset($redirect_url) ? $redirect_url : site_url('admin/company/list');
$safe_loader_image = isset($loader_image) ? $loader_image : site_url('assets/css/loading.svg');
$redirect_url_js = json_encode($safe_redirect_url, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Cache-Control" content="no-store">
	<title>Loading</title>
	<noscript>
		<meta http-equiv="refresh" content="0;url=<?= htmlspecialchars($safe_redirect_url, ENT_QUOTES, 'UTF-8'); ?>">
	</noscript>
	<style>
		html, body {
			margin: 0;
			height: 100%;
			background: #eef0f8;
		}
		#home_nav_loader {
			display: block;
			width: 100%;
			height: 100%;
			position: fixed;
			top: 0;
			left: 0;
			background: rgba(0, 0, 0, .5) url('<?= htmlspecialchars($safe_loader_image, ENT_QUOTES, 'UTF-8'); ?>') no-repeat center center;
			z-index: 100000;
		}
	</style>
</head>
<body>
	<div id="home_nav_loader" role="status" aria-label="Loading"></div>
	<script>
		(function () {
			var targetUrl = <?= $redirect_url_js; ?>;

			function rememberHomeLoading() {
				try {
					sessionStorage.setItem('dfosHomeLoading', '1');
					return true;
				} catch (error) {
					void error;
					return false;
				}
			}

			rememberHomeLoading();
			window.requestAnimationFrame(function () {
				window.requestAnimationFrame(function () {
					window.location.replace(targetUrl);
				});
			});
		})();
	</script>
</body>
</html>
