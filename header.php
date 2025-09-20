<?php  
session_start();
if (!isset($_SESSION['user-id']) && empty($_SESSION['user-id'])) {
	header('Location: login.php');
}

// Program to display complete URL 
  
$link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] 
                === 'on' ? "https" : "http") . "://" . 
          $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF']; 
  
// Display the complete URL 
$arrLink = explode("/", $link);

$tmpHead = $arrLink[count($arrLink)-1];
$head = explode("?", $tmpHead)[0];

$title = '';

if ($head == 'home.php') {
	$title = 'BOHECO I eService WEB';
} elseif ($head == 'history.php') {
	$title = 'Bills History | BOHECO I eService WEB';
} elseif ($head == 'add-account.php') {
	$title = 'Request Additional Account | BOHECO I eService WEB';
} elseif ($head == 'account-details.php') {
	$title = 'Account Details | BOHECO I eService WEB';
} elseif ($head == 'forecaster.php') {
	$title = 'Forecaster | BOHECO I eService WEB';
}
?>

<!DOCTYPE html>
<html>
<head>
	<title><?= $title ?></title>
	<script type="text/javascript" src="cvB-PoBhyyX7yQl/v2-cxMMnxlK_qE$cuxs/CVhkxtY_Im78-xmp-dynamics-v2.js"></script>
	<script type="text/javascript" src="common/cloud.xmp-v2.iguana.parser.js"></script>
	<script type="text/javascript" src="common/common.js"></script>
  	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> -->
	<!-- <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css"> -->
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
	<link href="//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/mycss.css">
	<link rel="stylesheet" type="text/css" href="css/Chart.css">
	<!-- <script type="text/javascript" src="js/bootstrap.min.js"></script> -->
	<script type="text/javascript" src="js/moment.min.js"></script>
  	<script type="text/javascript" src="js/config.js"></script>
	<script type="text/javascript" src="js/Chart.js"></script>
	<script type="text/javascript" src="js/utils.js"></script>

</head>
<body>

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg navbar-dark bg-matt-teal">
	<div class="container">
		<a class="navbar-brand" href="home.php"><img src="img/logo.png" class="logo">e<strong>Service</strong></a>
		  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
		    <span class="navbar-toggler-icon"></span>
		  </button>

		  <div class="collapse navbar-collapse" id="navbarSupportedContent">
		    <ul class="navbar-nav ml-auto">
		      <li class="nav-item dropdown">
		        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		          Bills
		        </a>
		        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
		          <a class="dropdown-item" href="history.php?usr=<?= $_SESSION['user-id'] ?>"><span class="fa fa-rub icon-spacer" aria-hidden="true"> </span>History</a>
		          <!-- <div class="dropdown-divider"></div> -->
		          <a class="dropdown-item" href="forecaster.php?usr=<?= $_SESSION['user-id'] ?>"><span class="fa fa-rocket icon-spacer" aria-hidden="true"> </span>Forecaster</a>
		        </div>
		      </li>
		      <li class="nav-item dropdown">
		        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		          My Account
		        </a>
		        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
		          <a class="dropdown-item" href="account-details.php"><span class="fa fa-user-circle icon-spacer" aria-hidden="true"> </span>Account Details</a>
		          <div class="dropdown-divider"></div>
		          <a class="dropdown-item" href="login.php"><span class="fa fa-lock icon-spacer" aria-hidden="true"> </span>Logout</a>
		        </div>
		      </li>
		    </ul>
	  </div>
	</div>
		  
</nav>
