$parentIp = config.parentIp;
$billingGetAccountDetails = config.billingGetAccountDetails;
$mchsGetAllAccounts = config.mchsGetAllAccounts;
$billingGetPreviousFiveBills = config.billingGetPreviousFiveBills;
$billingGetCurrentBill = config.billingGetCurrentBill;
$billingGetBillsHistory = config.billingGetBillsHistory;

$(document).ready(function(){
	// SUPPLY CURRENT BILL
	var defaultAcct = null;

	$.ajax({
		url : $parentIp + $mchsGetAllAccounts + 'uid=' + $.getBake(getUrlParameter('usr')) + '&q=' + $.getMethod('CVS_Q'),
		success	: function(parsedData) {
			var dataRaw = $.incarcerate(parsedData);
			var data = JSON.parse(dataRaw);
			var i = 0;
			defaultAcct =  $.urlDecode_utf8(data[0]['AccountNo']);
			
			loadData(defaultAcct);
			$.each(data, function(index, element) {
				$('#acct-nos').append('<button id="' + $.urlDecode_utf8(data[index]['AccountNo']) + '" class="btn btn-sm ' + (defaultAcct==$.urlDecode_utf8(data[index]['AccountNo']) ? 'btn-warning' : 'btn-border-white') + ' white" style="margin-right: 5px;">' + $.urlDecode_utf8(data[index]['AccountNo']) + '</button>');
				i++;
			});

			// GET EVENTS FOR ACCOUNT NUMBER BUTTONS
			$('button').on('click', function() {
				defaultAcct = this.id;				
				for(x=0; x<(i+1); x++) {
					$('button:eq(' + x +')').removeClass('btn-warning').addClass('btn-border-white');
				}
				loadData(defaultAcct);
				$(this).removeClass('btn-border-white').addClass('btn-warning');				
			});
		},
		error : function() {
			alert('Internal server error');
		}
	});

	function loadData(acctNo) {
		// LOAD NAME AND OTHER ACCOUNT DETAILS
		$('#name').text('Loading...');
		$('#address').text('Loading...');

		// Loadbars
		$('#loadbar-forecast-one').addClass('show').removeClass('hide');
		$('#loadbar-forecast-two').addClass('show').removeClass('hide');
		$('#loadbar-forecast-three').addClass('show').removeClass('hide');

		// Texts
		$('#one').text('...');
		$('#two').text('...');
		$('#three').text('...');
		$.ajax({
			url : $parentIp + $billingGetAccountDetails + 'r=' + $.getBake(acctNo) + '&q=' + $.getMethod('CVS_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);

				// POPULATE DATA
				$('#name').text($.urlDecode_utf8(data[0]['ConsumerName']));
				$('#address').text($.urlDecode_utf8(data[0]['ConsumerAddress']));
			},
			error : function(message) {
				$('#name').text('...');
				$('#address').text('...');
				alert('Internal server error.');
			}
		});

		// FORECAST
		loadForecast(acctNo);
	}

	function loadForecast(acctNo) {		
		$.ajax({
			url : $parentIp + $billingGetBillsHistory + 'r=' + $.getBake(acctNo) + '&src=hist&q=' + $.getMethod('CVS_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);
				// SET NEXT MONTH
				$one = getAverage(parseFloat($.urlDecode_utf8(data[0]['NetAmount'])), parseFloat($.urlDecode_utf8(data[2]['NetAmount'])), parseFloat($.urlDecode_utf8(data[2]['NetAmount'])));
				$('#one').text(numberWithCommas($one));

				// SET NEXT NEXT MONTH
				$two = getAverage(parseFloat($('#one').text()), parseFloat($.urlDecode_utf8(data[0]['NetAmount'])), parseFloat($.urlDecode_utf8(data[1]['NetAmount'])));
				$('#two').text(numberWithCommas($two));

				// SET NEXT NEXT NEXT MONTH
				$three = getAverage(parseFloat($('#one').text()), parseFloat($('#two').text()), parseFloat($.urlDecode_utf8(data[0]['NetAmount'])));
				$('#three').text(numberWithCommas($three));
			},
			error : function() {
				alert('Internal server error!');
			}
		}).done(function(){
			$('#loadbar-forecast-one').addClass('hide').removeClass('show');
			$('#loadbar-forecast-two').addClass('hide').removeClass('show');
			$('#loadbar-forecast-three').addClass('hide').removeClass('show');
		});
	}

	function getAverage(one, two, three) {
		return (one + two + three)/3;
	}


	if ($(window).height() > $('body').height()) {
		$('footer').addClass('fixed-bottom');
	} else {
		$('footer').removeClass('fixed-bottom');
	}
});