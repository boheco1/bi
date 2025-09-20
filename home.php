<?php 

include 'header.php';
?>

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
	<div class="row h-100">
		<!-- CURRENT BILL -->
		<div class="col-lg-6 col-md-6 col-sm-12">
			<div class="card">
				<div class="card-header"><span><strong>Current Bill</strong></span></div>
				<div class="card-body">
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
					<div class="divider"></div>
					<br>
					<a href="history.php?usr=<?= $_SESSION['user-id'] ?>" class="btn btn-warning btn-sm white"><span class="fa fa-eye icon-spacer"></span>Full Details</a>
				</div>
			</div>
		</div>

		<!-- BRIEF BILL HISTORY -->
		<div class="col-lg-6 col-md-6 col-sm-12">
			<div class="card">
				<div class="card-header"><span><strong>Previous 5 Bills</strong></span></div>
				<div class="card-body">
					<table class="table">
						<tr>
							<td width="30"><span class="fa" id="prev-one-icon"></span></td>
							<td class="text-center" id="prev-one-month">...</td>
							<th width="150" class="text-right" id="prev-one-amt"></th>
						</tr>
						<tr>
							<td width="30"><span class="fa" id="prev-two-icon"></span></td>
							<td class="text-center" id="prev-two-month">...</td>
							<th width="150" class="text-right" id="prev-two-amt"></th>
						</tr>
						<tr>
							<td width="30"><span class="fa" id="prev-three-icon"></span></td>
							<td class="text-center" id="prev-three-month">...</td>
							<th width="150" class="text-right" id="prev-three-amt"></th>
						</tr>
						<tr>
							<td width="30"><span class="fa" id="prev-four-icon"></span></td>
							<td class="text-center" id="prev-four-month">...</td>
							<th width="150" class="text-right" id="prev-four-amt"></th>
						</tr>
						<tr>
							<td width="30"><span class="fa" id="prev-five-icon"></span></td>
							<td class="text-center" id="prev-five-month">...</td>
							<th width="150" class="text-right" id="prev-five-amt"></th>
						</tr>
					</table>
					<div class="divider" style="margin-bottom: 10px;"></div>
					<a href="history.php?usr=<?= $_SESSION['user-id'] ?>" class="btn btn-warning btn-sm white"><span class="fa fa-eye icon-spacer"></span>Full Details</a>
				</div>
			</div>
		</div>
		
		<!-- GRAPH -->
		<div class="col-lg-12 col-md-12 col-sm-12" style="margin-top: 20px;">
			<div class="card">
				<div class="card-header">
					<span><strong>Graphical Analysis</strong></span>
				</div>
				<div class="card-body">
					<canvas id="homeBar"></canvas>
				</div>
			</div>
		</div>

		<!-- UESR NOT FOUND -->
        <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="add-account-home-modal">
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

        <script type="text/javascript" src="js/home.js"></script>
	</div>	
</div>

<?php include 'footer.php' ?>