$parentIp = config.parentIp;
$checkAcctNoLink = config.checkAcctNoLink;
$mchsRequestAdditionalAccount = config.mchsRequestAdditionalAccount;

$(document).ready(function() {

	// VERIFY CLICK
	$('#verify-add').on('click', function(e) {
		e.preventDefault();
		$('#loadbar-add-accnt').text('Wait...');
		$.ajax({
			url : $parentIp + $checkAcctNoLink + 'r=' + $.getBake($('#acctno').val()) + '&q=' + $.getMethod('CVS_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData); 
				var data = JSON.parse(dataRaw);
				if (jQuery.isEmptyObject(data)) {
					$('#accnt-not-found').modal('show');
					$('#verified-accnt-data').removeClass('show').addClass('hide');
				} else {
					$('#verified-accnt-data').removeClass('hide').addClass('show');
					// SUPPLY DATA
					$('#accnt-name').text($.urlDecode_utf8(data[0]['ConsumerName']));
					$('#accnt-address').text($.urlDecode_utf8(data[0]['ConsumerAddress']));
					$('#accnt-no').text($('#acctno').val());
				}
				$('#loadbar-add-accnt').text('...');
			},
			error : function(message) {
				$('#loadbar-add-accnt').text('...');
				$('#verified-accnt-data').removeClass('show').addClass('hide');
				alert('Internal server error!');
			}
		}).done(function(response) {
			if ($(window).height() > $('body').height()) {
				$('footer').addClass('fixed-bottom');
			} else {
				$('footer').removeClass('fixed-bottom');
			}
		});
	});


	// REQUEST CLICK
	$('#request-add-button').on('click', function(e) {
		e.preventDefault();
		
		$('#loadbar-request').removeClass('hide').addClass('show');
		$.ajax({
			url : $parentIp + $mchsRequestAdditionalAccount + 'r=' + $.getBake($('#accnt-no').text()) + '&data=' + $.getBake(getUrlParameter('usr')) + '&q=' + $.getMethod('CVS_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);
				$('#loadbar-request').removeClass('show').addClass('hide');
				if (jQuery.isEmptyObject(data)) {
					alert('Internal server error!');
				} else {
					$('#loadbar-add-modal').modal('hide');					
					if (data['response'] == 'ok') {
						$('#request-successful-modal').modal('show');
					} else if (data['response'] == 'accnt_in_use') {
						alert("This account is already being used by another user. If this is your account and you're' certain that you didn't let somebody use this you may go to our main office. (ERR_750: " + data['response'] + ")");
					} else if (data['response'] == 'accnt_pending') {
						alert("You already have a pending request on this account. Just sit and wait 'til one of BOHECO I personnels are going to verify and confirm your request. Once verified, this account will automatically be displayed on your dashboard. (ERR_760: " + data['response'] + ")");
					} else {
						alert('There was an error upon sending your request. Please try again later. (ERR_780: ' + data['response'] + ')');
					}
				}
			}

		});
	});

	if ($(window).height() > $('body').height()) {
		$('footer').addClass('fixed-bottom');
	} else {
		$('footer').removeClass('fixed-bottom');
	}
});