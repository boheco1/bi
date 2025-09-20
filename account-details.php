<?php 

include 'header.php';

?>
<script type="text/javascript" src="js/account-details.js"></script>

<div class="account-header bg-matt-teal mh-75 shadow">
	<div class="container">
		<div class="row">
			<div class="col-lg-2 col-md-3 col-sm-12">
				<p class="text-center align-middle"><span class="fa fa-user-circle" style="font-size: 5.8em; color: white; margin-top: 6px;"></span></p>
			</div>
			<div class="col-lg-6 col-md-6">
				<p id="username" class="h2 white">...</p>
				<!-- <p id="username" class="white">...</p> -->
				<p class="white" style="padding: 0px;"><span id="acct-nos-acctDetails"></span></p>
			</div>
			<div class="col-md-2 col-lg-2 col-sm-12">
				<a href="add-account.php?usr=<?= $_SESSION['user-id'] ?>" class="btn btn-sm btn-warning" style="margin-bottom: 10px;" title="Add account to display."><i class="fa fa-plus"> </i> Add Account</a>
			</div>
			<div class="col-lg-2 col-md-2">
				<p class="white" style="font-size: .8em; padding: 5px; border: 1px solid #fff; border-radius: 3px;">User ID: <span id="user-id-acctDetails"><?= $_SESSION['user-id'] ?></span></p>
			</div>
		</div>
	</div>
</div>
<br>
<div class="container">
	<div class="row">
		<!-- BASIC DETAILS -->
		<div class="col-md-6">
			<div class="card">
				<div class="card-header bg-warning">
					<span class="white"><strong>Basic Details</strong></span>
				</div>
				<div class="card-body">
					<table class="table table-condensed table-striped">
						<tr>
							<td>Account Name</td>
							<th id="account-name">...</th>
						</tr>
						<tr>
							<td>Account Address</td>
							<th id="account-address">...</th>
						</tr>
						<tr>
							<td>Account Type</td>
							<th id="account-type">...</th>
						</tr>
						<tr>
							<td>Account Status</td>
							<th id="account-status">...</th>
						</tr>
						<tr>
							<td>Meter Number</td>
							<th id="meter-no">...</th>
						</tr>
						<tr>
							<td>Turn On No.</td>
							<th id="to-no">...</th>
						</tr>
					</table>
				</div>
			</div>
		</div>

		<!-- TECHNICAL DETAILS -->
		<div class="col-md-6">
			<div class="card">
				<div class="card-header bg-warning">
					<span class="white"><strong>Technical Details</strong></span>
				</div>
				<div class="card-body">
					<table class="table table-condensed table-striped">
						<tr>
							<td>Transformer</td>
							<th id="transformer">...</th>
						</tr>
						<tr>
							<td>Pole No.</td>
							<th id="pole-no">...</th>
						</tr>
						<tr>
							<td>Feeder</td>
							<th id="feeder">...</th>
						</tr>
						<tr>
							<td>Computing Mode</td>
							<th id="compute-mode">...</th>
						</tr>
						<tr>
							<td>Route</td>
							<th id="route">...</th>
						</tr>
						<tr>
							<td>Sequence Number</td>
							<th id="sequence-no">...</th>
						</tr>
					</table>
				</div>
			</div>
		</div>
		

		<!-- Complaints History -->
		<div class="col-md-12">
			<div class="card" style="margin-top: 10px;">
				<div class="card-header bg-secondary">
					<span class="white"><strong>This Account's Complaint History</strong></span>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-condensed table-striped" id="complaints-table">

						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include 'footer.php'; ?>