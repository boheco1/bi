<?php 

include 'header.php';

?>
<script type="text/javascript" src="js/forecaster.js"></script>
<div class="account-header bg-matt-teal mh-75 shadow">
	<div class="container">
		<div class="row">
			<div class="col-lg-2 col-md-3 col-sm-12">
				<p class="text-center align-middle"><span class="fa fa-user-circle" style="font-size: 5.8em; color: white; margin-top: 6px;"></span></p>
			</div>
			<div class="col-lg-6 col-md-6">
				<p id="name" class="h2 white">...</p>
				<p id="address" class="white">...</p>
				<p class="white" style="padding: 0px;"><span id="acct-nos"></span></p>
			</div>
			<div class="col-md-2 col-lg-2 col-sm-12">
				<a href="add-account.php?usr=<?= $_SESSION['user-id'] ?>" class="btn btn-sm btn-warning" style="margin-bottom: 10px;" title="Add account to display." id="add-account-home"><i class="fa fa-plus"> </i> Add Account</a>
			</div>
			<div class="col-lg-2 col-md-2">
				<p class="white" style="font-size: .8em; padding: 5px; border: 1px solid #fff; border-radius: 3px;">User ID: <span id="user-id"><?= $_SESSION['user-id'] ?></span></p>
			</div>
		</div>
	</div>
</div>
<br>

<div class="container">
	<h4>Forecaster</h4>
	<hr>
	<p><i>These are your possible bills for the next three months. <span style="color: red;"><strong>NOTE</strong></span> that these are just the forecasted/estimated amounts based on your previous bills and all other factors that affects your payables such as the rates in parallel with the months (because some month's rates are higher than the others), this is just a hint on your future bills, not your exact payables.</i></p>
	<div class="row">
		<!-- next month -->
		<div class="col-lg-4 col-md-4 col-sm-12" style="margin-top: 10px;">
			<div class="card">
				<div class="card-header">
					<span><strong><?= date('F Y', strtotime('+1 month')) ?></strong></span>
					<div class="spinner-border text-warning pull-right" role="status" id="loadbar-forecast-one" style="margin-right: 10px;">
					  <span class="sr-only">Loading...</span>
					</div>
				</div>
				<div class="card-body">
					<h1 class="red text-center" id="one">...</h1>
				</div>
			</div>
		</div>

		<!-- next next month -->
		<div class="col-lg-4 col-md-4 col-sm-12" style="margin-top: 10px;">
			<div class="card">
				<div class="card-header">
					<span><strong><?= date('F Y', strtotime('+2 months')) ?></strong></span>
					<div class="spinner-border text-warning pull-right" role="status" id="loadbar-forecast-two" style="margin-right: 10px;">
					  <span class="sr-only">Loading...</span>
					</div>
				</div>
				<div class="card-body">
					<h1 class="red text-center" id="two">...</h1>
				</div>
			</div>
		</div>

		<!-- next next next month -->
		<div class="col-lg-4 col-md-4 col-sm-12" style="margin-top: 10px;">
			<div class="card">
				<div class="card-header">
					<span><strong><?= date('F Y', strtotime('+3 months')) ?></strong></span>
					<div class="spinner-border text-warning pull-right" role="status" id="loadbar-forecast-three" style="margin-right: 10px;">
					  <span class="sr-only">Loading...</span>
					</div>
				</div>
				<div class="card-body">
					<h1 class="red text-center" id="three">...</h12>
				</div>
			</div>
		</div>

		<br>
		<br>
		<br>
		<br>
	</div>
</div>


<?php include 'footer.php'; ?>