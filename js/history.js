$parentIp = config.parentIp;
$billingGetAccountDetails = config.billingGetAccountDetails;
$mchsGetAllAccounts = config.mchsGetAllAccounts;
$billingGetPreviousFiveBills = config.billingGetPreviousFiveBills;
$billingGetCurrentBill = config.billingGetCurrentBill;
$billingGetBillsHistory = config.billingGetBillsHistory;

$(document).ready(function() {
	// SUPPLY CURRENT BILL
	var defaultAcct = null;

	$.ajax({
		url : $parentIp + $mchsGetAllAccounts + 'uid=' + $.getBake(getUrlParameter('usr')) + '&q=' + $.getMethod('CVS_Q'),
		success	: function(parsedData) {
			var dataRaw = $.incarcerate(parsedData);
			var data = JSON.parse(dataRaw);
			var i = 0;
			defaultAcct =  $.urlDecode_utf8(data[0]['AccountNo']);
			// if ($.urlDecode_utf8(data[0]['Paid']) == 'YES') {
				
			// } else {
				
			// }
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
				$('#history-year-select').val('All');
				loadData(defaultAcct);
				$(this).removeClass('btn-border-white').addClass('btn-warning');				
			});
		},
		error : function() {
			alert('Internal server error');
		}
	}).done(function(){
		$('#loadbar-history').addClass('hide').removeClass('show');
	});

	function loadData(acctNo) {
		// LOAD NAME AND OTHER ACCOUNT DETAILS
		$('#name').text('Loading...');
		$('#address').text('Loading...');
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

		// LOAD CURRENT BILL
		$('#current-net-amnt').text('...');
		$('#current-kwh-used').text('...');
		$('#current-billing-month').text('...');
		$('#current-due-date').text('...');
		$.ajax({
			url	: $parentIp + $billingGetCurrentBill + 'r=' + $.getBake(acctNo) + '&q=' + $.getMethod('CVS_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);

				// POPULATE DATA
				if ($.urlDecode_utf8(data['response']) == 'ok') {
					if ($.urlDecode_utf8(data['Paid']) == 'YES') {
						$('#current-net-amnt').removeClass('red').addClass('teal');
						$('#current-net-amnt').text('₱ ' + numberWithCommas($.urlDecode_utf8(data['NetAmount']))).append('<i class="teal fa fa-check-circle pull-left" title="Bill already paid"></i>');
					} else {
						$('#current-net-amnt').removeClass('teal').addClass('red');
						$('#current-net-amnt').text('₱ ' + numberWithCommas($.urlDecode_utf8(data['NetAmount']))).append('<i class="red fa fa-exclamation-circle pull-left" title="Bill not yet paid"></i>');
					}					
					$('#current-kwh-used').text($.urlDecode_utf8(data['PowerKWH']));
					$('#current-billing-month').text(moment($.urlDecode_utf8(data['ServicePeriodEnd'])).format('MMMM Y'));
					$('#current-due-date').text(moment($.urlDecode_utf8(data['DueDate'])).format('MMMM D, Y'));
					$('#bill-no').text($.urlDecode_utf8(data['BillNumber']));
					$('#prev-reading').text($.urlDecode_utf8(data['PowerPreviousReading']));
					$('#pres-reading').text($.urlDecode_utf8(data['PowerPresentReading']));
					$('#date-from').text($.urlDecode_utf8(data['ServiceDateFrom']));
					$('#date-to').text($.urlDecode_utf8(data['ServiceDateTo']));
					$('#core-loss').text($.urlDecode_utf8(data['CoreLoss']));
					$('#demand').text($.urlDecode_utf8(data['DemandKW']));
					$('#vat').text(numberWithCommas($.urlDecode_utf8(data['Item2'])));
					$('#sc-subsidy').text($.urlDecode_utf8(data['SeniorCitizenSubsidy']));
					$('#transformer-rental').text($.urlDecode_utf8(data['TransformerRental']));
					$('#sl-amount').text(numberWithCommas($.urlDecode_utf8(data['SystemLossAmt'])));
				} else {
					alert('Query error! Account number may not exist of internal server pipe connection has been broken. Try again later.')
				}				
			},
			error : function (message) {
				alert('Internal server error');
			}
		});

		// LOAD HISTORY
		loadHistory(acctNo, moment().year());
	}

	function loadHistory(acctNo, year) {
		$('#loadbar-history').addClass('show').removeClass('hide');
		clearTableRows();
		supplyHeaders();
		$.ajax({
			url : $parentIp + $billingGetBillsHistory + 'r=' + $.getBake(acctNo) + '&src=' + year + '&q=' + $.getMethod('CVS_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);
				$.each(data, function(index, element) {
					if (index != 0) {
						addRows($.incarcerate(data[index]['IsPaid']), $.incarcerate(data[index]['ServicePeriodEnd']), numberWithCommas($.incarcerate(data[index]['PowerKWH'])), '₱ ' + numberWithCommas($.incarcerate(data[index]['NetAmount'])));
					} 					
				});
			},
			error : function() {
				alert('Internal server error!');
			}
		}).done(function(response) {
			if ($(window).height() > $('body').height()) {
				$('footer').addClass('fixed-bottom');
			} else {
				$('footer').removeClass('fixed-bottom');
			}
			$('#loadbar-history').addClass('hide').removeClass('show');
		});
	}

	function supplyHeaders() {
		$('#bills-history-table').append('<tr><td width=30></td><th>Billing Month</th><th>KWH Usage</th><th>Net Amount</th></tr>');
	}

	function addRows(isPaid, servicePeriod, kwhUsage, netAmount) {
		$('#bills-history-table').append('<tr><td title="' + (isPaid==0 ? 'Not paid' : 'Paid') + '"><i class="fa ' + (isPaid==0 ? 'fa-times-circle red' : 'fa-check-circle teal') + '"></i></td><td>' + servicePeriod + '</td><td>' + kwhUsage + '</td><th>' + netAmount + '</th></tr>');
	}

	function clearTableRows() {
		$('#bills-history-table tr').remove();
	}

	// FILTER YEAR
	$('#history-year-select').on('change', function(){
		loadHistory(defaultAcct, this.value);
	});

});