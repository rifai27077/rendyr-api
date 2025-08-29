<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<script src="https://www.google.com/recaptcha/api.js?render=6LeztLYrAAAAAJxcTI-Mah6JhdBjGxLkoKtraMjq"></script>
	<script>
		function run() {
		  grecaptcha.ready(function() {
			grecaptcha.execute('6LeztLYrAAAAAJxcTI-Mah6JhdBjGxLkoKtraMjq', {action: 'register'})
			  .then(function(token) {
				if (window.Android && Android.onCaptchaSuccess) {
				  Android.onCaptchaSuccess(token);
				}
			  })
			  .catch(function(e) {
				if (window.Android && Android.onCaptchaSuccess) {
				  Android.onCaptchaSuccess(''); // kirim kosong kalau gagal
				}
			  });
		  });
		}
		window.onload = run;
	</script>
</head>
<body>
<p>Sedang memverifikasi…</p>
</body>
</html>
