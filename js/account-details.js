$parentIp = config.parentIp;
$billingGetAccountDetails = config.billingGetAccountDetails;
$mchsGetAllAccounts = config.mchsGetAllAccounts;
$mchsGetUserData = config.mchsGetUserData;
$mchsComplaintsHistory = config.mchsComplaintsHistory;

$(document).ready(function() {
	var defaultAcct = null;

	$.ajax({
		url : $parentIp + $mchsGetAllAccounts + 'uid=' + $.getBake($('#user-id-acctDetails').text()) + '&q=' + $.getMethod('CVS_Q'),
		success	: function(parsedData) {
			var dataRaw = $.incarcerate(parsedData);
			var data = JSON.parse(dataRaw);
			var i = 0;
			defaultAcct =  $.urlDecode_utf8(data[0]['AccountNo']);
			loadData(defaultAcct);
			$.each(data, function(index, element) {
				$('#acct-nos-acctDetails').append('<button id="' + $.urlDecode_utf8(data[index]['AccountNo']) + '" class="btn btn-sm ' + (defaultAcct==$.urlDecode_utf8(data[index]['AccountNo']) ? 'btn-warning' : 'btn-border-white') + ' white" style="margin-right: 5px;">' + $.urlDecode_utf8(data[index]['AccountNo']) + '</button>');
				i++;
			});
			// LOAD USER DATA
			loadUserData($('#user-id-acctDetails').text());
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

	function loadUserData(userId) {
		$('#username').text('Loading...');
		$.ajax({
			url : $parentIp + $mchsGetUserData + 'data=' + $.getBake(userId) + '&q=' + $.getMethod('RSV_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);
				if ($.urlDecode_utf8(data['response']) == 'ok') {
					$('#username').text($.urlDecode_utf8(data['Username']));
				} else {
					alert('Internal server error! Try again later.')
				}				
			}
		});
	}

	function loadData(acctNo) {
		$.ajax({
			url : $parentIp + $billingGetAccountDetails + 'r=' + $.getBake(acctNo) + '&q=' + $.getMethod('CVS_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);

				// POPULATE DATA
				$('#account-name').text($.urlDecode_utf8(data[0]['ConsumerName']));
				$('#account-address').text($.urlDecode_utf8(data[0]['ConsumerAddress']));
				$('#account-type').text(getAccountType($.urlDecode_utf8(data[0]['ConsumerType'])));				
				$('#account-status').text($.urlDecode_utf8(data[0]['AccountStatus']));
				$('#meter-no').text($.urlDecode_utf8(data[0]['MeterNumber']));
				$('#to-no').text($.urlDecode_utf8(data[0]['TurnOnNumber']));
				$('#transformer').text($.urlDecode_utf8(data[0]['Transformer'])==null ? 'not specified' : $.urlDecode_utf8(data[0]['Transformer']));
				$('#pole-no').text($.urlDecode_utf8(data[0]['Pole'])==null ? 'not specified' : $.urlDecode_utf8(data[0]['Pole']));
				$('#feeder').text($.urlDecode_utf8(data[0]['Feeder'])==null ? 'not specified' : $.urlDecode_utf8(data[0]['Feeder']));
				$('#compute-mode').text($.urlDecode_utf8(data[0]['ComputeMode'])==null ? 'not specified' : $.urlDecode_utf8(data[0]['ComputeMode']));
				$('#route').text($.urlDecode_utf8(data[0]['Route'])==null ? 'not specified' : $.urlDecode_utf8(data[0]['Route']));
				$('#sequence-no').text($.urlDecode_utf8(data[0]['SequenceNumber'])==null ? 'not specified' : $.urlDecode_utf8(data[0]['SequenceNumber']));	

				// COMPLAINTS
				loadComplaints(acctNo); 
			},
			error : function(message) {
				$('#username').text('...');
				alert('Internal server error.');
			}
		});	
	}

	function loadComplaints(acctNo) {
		$.ajax({
			url : $parentIp + $mchsComplaintsHistory + 'r=' + $.getBake(acctNo) + '&q=' + $.getMethod('RSV_Q'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);
				clearTableRows();
				$('#complaints-table').append(addTableHeaders());
				$.each(data, function(index, element) {
					$('#complaints-table').append(addTableRow(
						data[index]['SMNo'],
						data[index]['Complaint'],
						data[index]['DateComplaint'],
						data[index]['DateExecuted'],
						data[index]['ORNumber'],
						data[index]['ORDate']
					));
				});
			}
		}).done(function(response) {
			if ($(window).height() > $('body').height()) {
				$('footer').addClass('fixed-bottom');
			} else {
				$('footer').removeClass('fixed-bottom');
			}
		});;
	}

	function addTableHeaders() {
		return '<tr><th>Service Memo No.</th><th>Complaint</th><th>Date of Complain</th><th>Date Executed</th><th>OR Number</th><th>OR Date</th></tr>';
	}

	function addTableRow(smno, complaint, datecomplaint, dateexecuted, orno, ordate) {
		return '<tr><td>' + smno + '</td><td>' + complaint + '</td><td>' + datecomplaint + '</td><td>' + dateexecuted + '</td><td>' + orno + '</td><td>' + ordate + '</td></tr>';
	}

	function clearTableRows() {
		$('#complaints-table tr').remove();
	}

});