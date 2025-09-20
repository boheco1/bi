<?php 

include 'header.php';

?>

<script type="text/javascript" src="js/history.js"></script>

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

<div class="container">
	<br>
	<div class="row">
		<!-- PRESENT/LATEST BILL -->
		<div class="col-lg-12 col-md-12 col-sm-12">
			<div class="card">
				<div class="card-header">
					<span><strong>Latest Bill</strong></span>
				</div>
				<div class="card-body">
					<div class="row">
						<!-- FIRST COL -->
						<div class="col-lg-6 col-md-6 col-sm-12">
							<h1 class="card-title text-center red" id="current-net-amnt">...</h1>
							<br>
							<table class="table">
								<tr>
									<td>KwH Used</td>
									<th id="current-kwh-used">...</th>
								</tr>
								<tr>
									<td>Billing Month</td>
									<th id="current-billing-month">...</th>
								</tr>
								<tr>
									<td>Due Date</td>
									<th id="current-due-date">...</th>
								</tr>
							</table>
						</div>

						<!-- SECOND COL -->
						<div class="col-lg-3 col-md-3 col-sm-12">
							<table class="table table-condensed">
								<tr>
									<td>Bill Number :</td>
									<th id="bill-no"></th>
								</tr>
								<tr>
									<td>Prev. Reading :</td>
									<th id="prev-reading"></th>
								</tr>
								<tr>
									<td>Pres. Reading :</td>
									<th id="pres-reading"></th>
								</tr>
								<tr>
									<td>Date From :</td>
									<th id="date-from"></th>
								</tr>
								<tr>
									<td>Date To :</td>
									<th id="date-to"></th>
								</tr>
								<tr>
									<td>Core Loss :</td>
									<th id="core-loss"></th>
								</tr>
							</table>
						</div>

						<!-- THIRD COL -->
						<div class="col-lg-3 col-md-3 col-sm-12">
							<table class="table table-condensed">
								<tr>
									<th>VAT :</th>
									<th id="vat"></th>
								</tr>
								<tr>
									<td>Katas ng VAT :</td>
									<th id="katas-vat">0.0</th>
								</tr>
								<tr title="Transform Rental">
									<td>Transformer Rntl.:</td>
									<td id="transformer-rental"></td>
								</tr>
								<tr title="Senior Citizen Discount">
									<td>SC Subsidy :</td>
									<th id="sc-subsidy"></th>
								</tr>
								<tr title="System's Loss Rate">
									<td>SL Rate :</td>
									<th id="sl-rate"></th>
								</tr>
								<tr title="System's Loss Amount">
									<td>SL Amount :</td>
									<th id="sl-amount"></th>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- HISTORY -->
		<div class="col-sm-12 col-md-12 col-lg-12" style="margin-top: 10px;">
			<div class="card">
				<div class="card-header">
					<span><strong>Bills History</strong></span>
					
					<div class="form-group pull-right" style="margin-bottom: 0px;">						
						<select class="form-control form-control-sm" id="history-year-select">
							<?php
								$presentYear = date('Y'); 
								for ($i=0; $i<(intval($presentYear)-1970); $i++) {
									$yr = $presentYear--;
									echo '<option value="' . $yr . '">' . $yr . '</option>';
								}
							?>
					    </select>
					</div>
					<p class="pull-right" style="padding: 0px; margin-top: 3px; margin-bottom: 0px; padding-right: 10px;">Filter Year</p>
					<div class="spinner-border text-warning pull-right" role="status" id="loadbar-history" style="margin-right: 10px;">
						  <span class="sr-only">Loading...</span>
						</div>
					</div>
				<div class="card-body">
					<table class="table table-condensed" id="bills-history-table">
						
					</table>
				</div>
			</div>
		</div>

	</div>
</div>

<?php include 'footer.php'; ?>