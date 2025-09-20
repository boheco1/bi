$parentIp = config.parentIp;
$billingGetAccountDetails = config.billingGetAccountDetails;
$mchsGetAllAccounts = config.mchsGetAllAccounts;
$billingGetPreviousFiveBills = config.billingGetPreviousFiveBills;
$billingGetCurrentBill = config.billingGetCurrentBill;

$(document).ready(function() {
	// LOAD DEFAULT NAME, ADDRESS, AND ACCOUNT NUMBERS
	var defaultAcct = null;
	// console.log($parentIp + $mchsGetAllAccounts + 'uid=' + $.getBake($('#user-id').text()) + '&q=' + $.getMethod('CVS_Q'));
	$.ajax({
		url : $parentIp + $mchsGetAllAccounts + 'uid=' + $.getBake($('#user-id').text()) + '&q=' + $.getMethod('CVS_Q'),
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
		console.log( $parentIp + $billingGetAccountDetails + 'r=' + $.getBake(acctNo) + '&q=' + $.getMethod('CVS_Q'));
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
			url	: $parentIp + $billingGetCurrentBill + 'r=' + $.getBake(acctNo) + '&q=' + $.getMethod('DVB_Q'),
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
				} else {
					alert('Query error! Account number may not exist of internal server pipe connection has been broken. Try again later.')
				}				
			},
			error : function (message) {
				alert('Internal server error');
			}
		});

		// LOAD PREVIOUS 5 BILLS
		var graphData = [5];
		var graphMonths = [5];
		$('#prev-one-month').text('...');
		$('#prev-one-amt').text('...');
		$('#prev-two-month').text('...');
		$('#prev-two-amt').text('...');
		$('#prev-three-month').text('...');
		$('#prev-three-amt').text('...');
		$('#prev-four-month').text('...');
		$('#prev-four-amt').text('...');
		$('#prev-five-month').text('...');
		$('#prev-five-amt').text('...');
		$.ajax({
			url : $parentIp + $billingGetPreviousFiveBills + 'r=' + $.getBake(acctNo) + '&q=' + $.getMethod('DVB_Q'),
			success : function (parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);

				// check if query is empty
				if (jQuery.isEmptyObject(data)) {
					alert('Query error! Account number may not exist of internal server pipe connection has been broken. Try again later.');
				} else {
					// SET DATA FOR GRAPH
					for (i=0; i<5; i++) {
						graphData[i] = $.urlDecode_utf8(data[i+1]['NetAmount']);
						graphMonths[i] = moment($.urlDecode_utf8(data[i+1]['ServicePeriodEnd'])).format('MMMM Y');
					}
					// PLOT ICONS
					$('#prev-one-icon').removeClass($.urlDecode_utf8(data[1]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal').addClass($.urlDecode_utf8(data[1]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal');
					$('#prev-two-icon').removeClass($.urlDecode_utf8(data[2]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal').addClass($.urlDecode_utf8(data[2]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal');
					$('#prev-three-icon').removeClass($.urlDecode_utf8(data[3]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal').addClass($.urlDecode_utf8(data[3]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal');
					$('#prev-four-icon').removeClass($.urlDecode_utf8(data[4]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal').addClass($.urlDecode_utf8(data[4]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal');
					$('#prev-five-icon').removeClass($.urlDecode_utf8(data[5]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal').addClass($.urlDecode_utf8(data[5]['IsPaid'])==0 ? 'fa-times-circle red' : 'fa-check-circle teal');
					// PLOT MONTHS
					$('#prev-one-month').text(moment($.urlDecode_utf8(data[1]['ServicePeriodEnd'])).format('MMMM Y'));
					$('#prev-two-month').text(moment($.urlDecode_utf8(data[2]['ServicePeriodEnd'])).format('MMMM Y'));
					$('#prev-three-month').text(moment($.urlDecode_utf8(data[3]['ServicePeriodEnd'])).format('MMMM Y'));
					$('#prev-four-month').text(moment($.urlDecode_utf8(data[4]['ServicePeriodEnd'])).format('MMMM Y'));
					$('#prev-five-month').text(moment($.urlDecode_utf8(data[5]['ServicePeriodEnd'])).format('MMMM Y'));
					// PLOT AMOUNTS
					$('#prev-one-amt').text('₱ ' + numberWithCommas($.urlDecode_utf8(data[1]['NetAmount'])));
					$('#prev-two-amt').text('₱ ' + numberWithCommas($.urlDecode_utf8(data[2]['NetAmount'])));
					$('#prev-three-amt').text('₱ ' + numberWithCommas($.urlDecode_utf8(data[3]['NetAmount'])));
					$('#prev-four-amt').text('₱ ' + numberWithCommas($.urlDecode_utf8(data[4]['NetAmount'])));
					$('#prev-five-amt').text('₱ ' + numberWithCommas($.urlDecode_utf8(data[5]['NetAmount'])));

					
				}
			},
			error : function(message) {
				alert('Internal server error');
			}
		}).done(function(response){
			// GRAPHING
			var color = Chart.helpers.color;
			var ctx = document.getElementById('homeBar').getContext('2d');

			var myGraph = new Chart(ctx, {
				type: 'bar',
				data: [],
				options: {
					responsive: true,
					legend: {
						position: 'top',
					},
					title: {
						display: true,
						text: '5-month Graphical Analysis of Your Bills'
					},
					scales: {
			            yAxes: [{
			                ticks: {
			                    beginAtZero: true
			                }
			            }]
			        }
				}
			});

			var barChartData = {
				labels: graphMonths,
				datasets: [{
					label: 'Amount',
					backgroundColor: color(window.chartColors.yellow).alpha(0.5).rgbString(),
					borderColor: window.chartColors.yellow,
					borderWidth: 1,
					data: graphData
				}]

			};
			
			myGraph.clear();

			myGraph = new Chart(ctx, {
				type: 'bar',
				data: barChartData,
				options: {
					responsive: true,
					legend: {
						position: 'top',
					},
					title: {
						display: true,
						text: '5-month Graphical Analysis of Your Bills'
					},
					scales: {
			            yAxes: [{
			                ticks: {
			                    beginAtZero: true
			                }
			            }]
			        }
				}
			});

		});
	}

});

