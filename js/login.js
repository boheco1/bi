$checkUser = config.checkUser;
$parentIp = config.parentIp;

$(document).ready(function(){

	$('#login-btn').click(function(e) {
		e.preventDefault();
		$('#loadbar-login-modal').modal({ backdrop : 'static', keyboard: false });
		$.ajax({
			url	: $parentIp + $checkUser + 'username=' + $.getBake($('#username').val() ) + '&password=' + $.getBake($('#password').val()) + '&q=' + $.getMethod('LGN_HASH'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);
				if (data['response'] == 'ok') {
					// alert('Login successful!');
					$('#loadbar-login-icon').removeClass('fa-clock-o').removeClass('amber').addClass('fa-check-circle').addClass('teal');
					$('#loadbar-login-title').removeClass('amber').addClass('teal').text('Redirecting...');
					$('#loadbar-login-details').text('Login successfully verified.').addClass('text-center');
					window.location.href  = "login-verification.php?username=" + data['uid'];
				} else if (data['response'] == 'not_found') {
					$('#user-not-found-modal').modal('show');
					closeModal();
				} else {
					alert('Internal server error!');
				}
			}
		});
	});

	function closeModal() {
	    $('#loadbar-login-modal').on('shown.bs.modal', function(e) {
	        $("#loadbar-login-modal").modal("hide");
	    });
	}
});