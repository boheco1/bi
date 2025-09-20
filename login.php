<?php 
session_start();

setcookie(session_name(), '', 100);
session_unset();
session_destroy();
$_SESSION = array();
  
?>
<!DOCTYPE html>
<html>
<head>
	<title>Login | BOHECO I eService WEB</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/mycss.css">
  <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
  <script type="text/javascript" src="cvB-PoBhyyX7yQl/v2-cxMMnxlK_qE$cuxs/CVhkxtY_Im78-xmp-dynamics-v2.js"></script>
  <script type="text/javascript" src="common/cloud.xmp-v2.iguana.parser.js"></script>
  <script type="text/javascript" src="common/common.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
  <script type="text/javascript" src="js/config.js"></script>
  <script type="text/javascript" src="js/login.js"></script>
</head>
<body class="login">

<div class="container">
  <div class="card border-0 shadow my-5">
    <div class="card-body p-5">
      <!-- TITLE -->
      	<h1 class="font-weight-light">BOHECO I e<strong>Service</strong></h1>
        <p>The <strong>official</strong> BOHECO I online web service tool.</p>
      	<br>
      	<br>
      	<br>
      	<br>
      	<div class="container">
      		<div class="row justify-content-center">
	      		<div class="col-md-6 col-sm-12">
	      			<div class="card">
			      		<div class="card-body login-card-padding">
			      			<!-- LOGIN FORM -->
			      			<form action="#">
			      				<div class="form-group">
			      					<label for="username">Username/Email</label>
			      					<input type="text" name="username" class="form-control" id="username">
			      				</div>
			      				<div class="form-group">
			      					<label for="password">Password</label>
			      					<input type="password" name="password" class="form-control" id="password">
			      				</div>
			      				<button type="submit" class="btn btn-teal" id="login-btn">Login</button>
			      			</form>
			      		</div>
			      	</div>
	      		</div>
	      	</div>   
      	</div>   

      	<br>

      	<p class="text-center">No account yet? <a href="signup.php">Sign Up</a> now!</p>
      	
      	<br>
      	<br>
      	<br>
      	<br>
      	<br>
      	<br>
      	<br>

      	<div>
      		<p class="text-center" style="color: #878787;">BOHECO I e<strong>Service WEB</strong> @ <?= date('Y') ?></p>
      	</div>

        <!-- WAIT LOADER -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="loadbar-login-modal">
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
                  <p class="text-center"><span id="loadbar-login-icon" class="fa fa-clock-o amber" style="font-size: 6em;"></span></p>
                  <h3 class="text-center amber" id="loadbar-login-title">Logging In...</h3>
                  <br>
                  <p style="padding-left: 20%; padding-right: 20%;" id="loadbar-login-details">Please wait patiently, it will only take a few seconds...</p>
                  <br>
                  <br>
                </div>                  
              </div>
            </div>
          </div>
        </div>

        <!-- UESR NOT FOUND -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="user-not-found-modal">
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
                  <h3 class="text-center red">Username not found!</h3>
                  <br>
                  <p style="padding-left: 20%; padding-right: 20%;">Make sure you enter your correct login. Also make sure you already created your BOHECO I Online Account. If you haven't yet, proceed to <a href="signup.php">Sign up</a></p>
                  <br>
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