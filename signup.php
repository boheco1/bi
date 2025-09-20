<?php 

?>
<!DOCTYPE html>
<html>
<head>
	<title>Sign Up | BOHECO I eService WEB</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/mycss.css">
  <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
  <script type="text/javascript" src="cvB-PoBhyyX7yQl/v2-cxMMnxlK_qE$cuxs/CVhkxtY_Im78-xmp-dynamics-v2.js"></script>
  <script type="text/javascript" src="common/cloud.xmp-v2.iguana.parser.js"></script>
  <script type="text/javascript" src="common/common.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
  <script type="text/javascript" src="js/config.js"></script>
  <script type="text/javascript" src="js/signup.js"></script>
</head>
<body class="login">

<div class="container">
  <div class="card border-0 shadow my-5">
    <div class="card-body p-5">
      <!-- TITLE -->
      	<h1 class="font-weight-light">BOHECO I e<strong>Service</strong> - Create Your Own Online Account!</h1>

      	<br>

      	<div class="container">
      		<div class="row justify-content-center">
	      		<div class="col-md-8 col=sm-12">
	      			<div class="card">
			      		<div class="card-body">
			      			
			      			<form action="#">
                    <div class="row">
                      <!-- ACCOUNT VERIFICATION-->
                      <div class="form-group col-md-10">
                        <label for="accountno"><span class="red">*</span> Enter Your BOHECO I Account No. For Verification</label>
                        <input type="number" step="1" name="accountno" class="form-control" id="accountno" required="true">
                      </div>
                      <div class="col-md-2">
                        <p style="margin-bottom: 8px;" class="red" id="verify-wait">*</p>
                        <a id="verify-button" class="btn btn-teal" style="color: white;">Verify</a>
                      </div>

                      <div class="divider" style="margin-top: 10px;"></div>
                      <br>

                      <!-- SIGN UP PROPER -->
                      <div class="form-group col-md-12">
                        <label for="name">Registered BOHECO I Account Name</label>
                        <input type="text" name="name" class="form-control" id="name" readonly="true">
                      </div>
                      <div class="form-group col-md-12">
                        <label for="address">Registered BOHECO I Account Address</label>
                        <input type="text" name="address" class="form-control" id="address" readonly="true">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="username" id="username-label"><span class="red">*</span> Username</label>
                        <input type="text" name="username" class="form-control" id="username" required="true" readonly="true">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="password"><span class="red">*</span> Password</label>
                        <input type="password" name="password" class="form-control" id="password" required="true" readonly="true">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="confirm-password"><span class="red">*</span> Confirm Password</label>
                        <input type="password" name="confirm-password" class="form-control" id="confirm-password" required="true" readonly="true">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="password-hint"><span class="red">*</span> Password Hint</label>
                        <input type="text" name="password-hint" class="form-control" id="password-hint" required="true" readonly="true">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="contact">Contact No.</label>
                        <input type="text" name="contact" class="form-control" id="contact" readonly="true">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" class="form-control" id="email" checked="true" readonly="true">
                      </div>
                      <div class="form-check" style="margin-left: 25px; margin-top: 10px; margin-bottom: 24px;">
                        <label class="form-check-label">
                          <!-- <input type="checkbox" class="form-check-input" value="">By clicking you agree to our <a href="" onclick="$('#terms-modal').modal('show'); return false;" id="terms">Privacy Statement & Terms</a>. -->
                          <input id="privacy-check" type="checkbox" class="form-check-input" value="">By clicking you agree to our <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target=".bd-example-modal-lg">Privacy Statement & Terms</button>
                        </label>
                      </div>
                      <div class="col-md-12">
                        <button id="create-acct-submit-btn" type="submit" class="btn btn-teal" disabled="true">Sign Up</button>
                      </div>
                      
                    </div>  			      				
			      			</form>
			      		</div>
			      	</div>
	      		</div>
	      	</div>   
      	</div>   

      	<br>

      	<p class="text-center">Already have an account? Go to <a href="login.php">Login</a> page.</p>
      	
      	<br>
      	<br>
      	<br>

      	<div>
      		<p class="text-center" style="color: #878787;">BOHECO I e<strong>Service WEB</strong> @ <?= date('Y') ?></p>
      	</div>

        <!-- TERMS & CONDITIONS MODAL -->
        <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Privacy Statement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="container">
                  <p>
                    By completing all the fields on this page, you're giving BOHECO I willingly the full authority to access the following:
                  </p>
                  <br>
                  <p>
                    <h3>Your Personal Information</h3>
                    <span>
                      We highly recommend you to provide your contact information (<i class="red">contact number and email address</i>) for the following purposes:
                      <br>
                      <br>
                      <strong>1. General Information Dissemination</strong>
                      <br>
                      Providing your personal contact number is a great way of informing you the latest information we can give, whether it's a power interruption, adivisories concerning you and BOHECO I, etc.

                      <br>
                      <br>
                      <strong>2. Automated Information Services</strong>
                      <br>
                      We at BOHECO I are currently developing new and innovative techniques on how to deliver your personal bills and all other transaction reports real time. And by providing an email address, we could easily send you those information automatically at the moment it has been created.

                      <br>
                      <br>
                      <strong>NOTE </strong> that we <strong>WILL NEVER USE</strong> any of those personal information we've collected on any of the following: <br>
                      <strong>1. Political Purposes</strong> <br>
                      <strong>2. Data Selling/Bargaining</strong> <br>
                      <strong>3. Personal Referrence</strong> <br>
                      <strong>4. Advertisement & Marketing</strong> <br>
                      <strong>5. Third-party Information Dissemination</strong>

                      <br>
                      <br>
                      We at BOHECO I explicitly understands the Republic Act No. 10173 (the Philippine Data Privacy Law) and duely comprehends the consequences if there are any violations committed by us. We are assuring you that your personal information <strong>STAYS WITH US AND US ALONE</strong>. 
                    </span>
                  </p>
                  
                </div>
                  
              </div>
            </div>
          </div>
        </div>

        <!-- VERIFICATION SUCCESS MODAL -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="verification-successful-modal">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="container">
                  <p class="text-center"><span class="fa fa-check-circle teal" style="font-size: 6em;"></span></p>
                  <h3 class="text-center teal">Verification Successful!</h3>
                  <br>

                  <p style="padding-left: 20%; padding-right: 20%;">You can now continue filling up all the necessary fields (fields indicated with '<i class="red">*</i>' on their labels) to create your account.</p>
                  <br>
                  <br>
                </div>                  
              </div>
            </div>
          </div>
        </div>

        <!-- VERIFICATION UNSUCCESSFUL MODAL -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="verification-unsuccessful-modal">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="container">
                  <p class="text-center"><span class="fa fa-times-circle red" style="font-size: 6em;"></span></p>
                  <h3 class="text-center red">Verification Unsuccessful!</h3><br>

                  <p style="padding-left: 20%; padding-right: 20%;">Make sure you're already a registered consumer of BOHECO I. If you are then make sure you're supplying your correct account number.</p>
                  <br>
                  <br>
                </div>                  
              </div>
            </div>
          </div>
        </div>

        <!-- EMPTY ACCT NO MODAL -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="acctno-null-modal">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="container">
                  <p class="text-center"><span class="fa fa-exclamation-circle red" style="font-size: 6em;"></span></p>
                  <h3 class="text-center red">Please supply a valid account number.</h3>
                  <br>
                  <br>
                </div>                  
              </div>
            </div>
          </div>
        </div>

        <!-- EMPTY FIELDS -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="fields-null-modal">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="container">
                  <p class="text-center"><span class="fa fa-exclamation-circle red" style="font-size: 6em;"></span></p>
                  <h3 class="text-center red">Please supply all the needed fields to proceed!</h3>
                  <br>
                  <br>
                </div>                  
              </div>
            </div>
          </div>
        </div>

        <!-- PASSWORD MISMATCH MODAL -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="password-mismatch-modal">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="container">
                  <p class="text-center"><span class="fa fa-exclamation-circle red" style="font-size: 6em;"></span></p>
                  <h3 class="text-center red">Password mismatch!</h3>
                  <br>
                  <br>
                </div>                  
              </div>
            </div>
          </div>
        </div>

        <!-- USERNAME EXIST -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="username-exist-modal">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="container">
                  <p class="text-center"><span class="fa fa-exclamation-circle red" style="font-size: 6em;"></span></p>
                  <h3 class="text-center red">Username already taken!</h3>
                  <br>
                  <p style="padding-left: 20%; padding-right: 20%;">Pick another username. This username is already been taken by another user. You can try combining your first and last name or even adding a numeric character after, before, or in the middle of it.</p>
                  <br>
                  <br>
                </div>                  
              </div>
            </div>
          </div>
        </div>

        <!-- WAIT LOADER -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="loadbar-create-modal">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="container">
                  <p class="text-center"><span id="loadbar-icon" class="fa fa-clock-o amber" style="font-size: 6em;"></span></p>
                  <h3 class="text-center amber" id="loadbar-title">Creating Account...</h3>
                  <br>
                  <p style="padding-left: 20%; padding-right: 20%;" id="loadbar-details">Please wait patiently, it will only take less than a minute mostly...</p>
                  <br>
                  <a href="login.php" class="btn btn-sm btn-teal" id="login-btn-on-create" hidden="true">Login</a>
                  <br>
                </div>                  
              </div>
            </div>
          </div>
        </div>

    </div>
  </div>
</div>


</body>
</html>