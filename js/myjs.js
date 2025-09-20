// ACCOUNT VERIFICATION
$parentIp = 'https://';
$checkAcctNoLink = 'inquiry-api/check-account.php?acctno=';

$(document).ready(function(){
	$('#verify-button').on('click', function(){
		$('#verify-wait').text('Wait...');
		$.ajax({
			url	: $parentIp + $checkAcctNoLink + $('#accountno').val(),
			success	: function(parsedData) {
				var data = JSON.parse(parsedData);
				alert(data[0]['ConsumerName']);
			}
		});
		$('#verify-wait').text('*');
	});
});
	