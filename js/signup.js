
$parentIp = config.parentIp;
$checkAcctNoLink = config.checkAcctNoLink;
$createAccount = config.createAccount;
$duplicateUsername = config.duplicateUsername;

$(document).ready(function(){

	var isNameTaken = false;

	// ACCOUNT VERIFICATION
	$('#verify-button').on('click', function(){
		$('#verify-wait').text('Wait...');
		//ADD ATTRIBUTES
		$('#username').attr('readOnly', 'true');
		$('#password').attr('readOnly', 'true');
		$('#confirm-password').attr('readOnly', 'true');
		$('#password-hint').attr('readOnly', 'true');
		$('#contact').attr('readOnly', 'true');
		$('#email').attr('readOnly', 'true');
		//TEST IF ACCOUNT NUMBER FIELD IS NULL
		if (jQuery.isEmptyObject($('#accountno').val())) {
			$('#acctno-null-modal').modal('show');
			$('#verify-wait').text('*');
		} else {
			$.ajax({
				url	: $parentIp + $checkAcctNoLink + 'r=' + $.getBake($('#accountno').val()) + '&q=' + $.getMethod('SGN_HASH'),
				success	: function(parsedData) {
					var dataRaw = $.incarcerate(parsedData);
					var data = JSON.parse(dataRaw);
					//alert(data[0]['ConsumerName']);
					if (jQuery.isEmptyObject(data)) {
						$('#verification-unsuccessful-modal').modal('show');
					} else {
						$('#verification-successful-modal').modal('show');
						// REMOVE READ ONLY
						$('#username').removeAttr('readOnly');
						$('#password').removeAttr('readOnly');
						$('#confirm-password').removeAttr('readOnly');
						$('#password-hint').removeAttr('readOnly');
						$('#contact').removeAttr('readOnly');
						$('#email').removeAttr('readOnly');

						//POPULATE THE NAME AND ADDRESS
						$('#name').val($.urlDecode_utf8(data[0]['ConsumerName']));
						$('#address').val($.urlDecode_utf8(data[0]['ConsumerAddress']));
					}
					$('#verify-wait').text('*');
				},
				error : function() {
					$('#verify-wait').text('*');
				}
			});
		}
	});

	//PRIVACY CHECK
	$('#privacy-check').on('click', function() {
		if($(this).prop("checked") == true && jQuery.isEmptyObject($('#name').val())==false){
			$('#create-acct-submit-btn').removeAttr('disabled');
        } else if($(this).prop("checked") == false){
            $('#create-acct-submit-btn').removeAttr('disabled').attr('disabled', 'true');
        }
	});

	// SUBMIT BUTTON
	$('#create-acct-submit-btn').click(function(e) {
		e.preventDefault();
		if (jQuery.isEmptyObject($('#name').val()) || jQuery.isEmptyObject($('#address').val()) || jQuery.isEmptyObject($('#username').val()) || jQuery.isEmptyObject($('#password').val()) || jQuery.isEmptyObject($('#confirm-password').val()) || jQuery.isEmptyObject($('#password-hint').val()) || jQuery.isEmptyObject($('#accountno').val())) { // IF NECESSARY FIELDS ARE EMPTY
			$('#fields-null-modal').modal('show');
		} else {
			if ($('#password').val() != $('#confirm-password').val()) { // IF PASSWORD AND CONFIRM PASSWORD DOEST MATCH
				$('#password-mismatch-modal').modal('show');				
			} else { // PROCEED TO CREATION
				if (isNameTaken) { // TEST IF USERNAME IS ALREADY TAKEN
					$('#username-exist-modal').modal('show');	
				} else { // IF NOT THEN INSERT
					$('#loadbar-create-modal').modal({ backdrop : 'static', keyboard: false });
					
					$.ajax({
						url	: $parentIp + $createAccount + 'acctno=' + $.getBake($('#accountno').val()) + '&username=' + $.getBake($('#username').val()) + '&password=' + $.getBake($('#password').val()) + '&hint=' + $.getBake($('#password-hint').val()) + '&contact=' + $.getBake($('#contact').val()) + '&email=' + $.getBake($('#email').val()) + '&q=' + $.getMethod('SGN_CHK'),
						success	: function(parsedData) {
							var dataRaw = $.incarcerate(parsedData);
							var data = JSON.parse(dataRaw);
							
							if (jQuery.isEmptyObject(data)) {
								// IF RESPONSE IF EMPTY WHICH IS TECHNICALLY IMPOSSIBLE BUT WE'RE GONNA PUT THIS ANYWAYS
							} else {
								if (data['response'] == 'ok') {
									$('#loadbar-icon').removeClass('fa-clock-o').removeClass('amber').addClass('fa-check-circle').addClass('teal');
									$('#loadbar-title').removeClass('amber').addClass('teal').text('Account Creation Successful!');
									$('#loadbar-details').text('You can now go back to the login page to try logging to your account!');
									$('#login-btn-on-create').removeAttr('hidden');
								} else {
									// $('#loadbar-create-modal').modal('hide');
									 alert("Account already exist! Go back to login.");
								}
							}
						},
						error : function() {
							// $('#loadbar-create-modal').modal('hide');
							alert("Internal Server Error! Try again in a few minutes.");
						}
					});
				}
					
			}
		}
	});

	// CONFIRM PASSWORD FOCUS OUT FOR PASSWORD MISMATCH TEST
	$('#confirm-password').focusout(function(){
		if ($('#password').val() != $('#confirm-password').val()) {
			$('#password-mismatch-modal').modal('show');			
		}
	});

	// DUPLICATE USERNAME
	$('#username').focusout(function() {
		$.ajax({
			url	: $parentIp + $duplicateUsername + 'r=' + $.getBake(this.value) + '&q=' + $.getMethod('SGN_UN_DUP'),
			success : function(parsedData) {
				var dataRaw = $.incarcerate(parsedData);
				var data = JSON.parse(dataRaw);
				if (!jQuery.isEmptyObject(data)) {
					if (data['response'] == 'ok') {
						isNameTaken = false;
						$('#username-label').text('').removeClass('red');
						$('#username-label').append('<i class="red">*</i> Username');
					} else {
						isNameTaken = true;
						$('#username-label').text('* Username already taken!').addClass('red');
					}
				}
			} 
		});
	});
});
	