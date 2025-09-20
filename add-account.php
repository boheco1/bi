<?php

include 'header.php';

?>
<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">
<script type="text/javascript" src="js/add-account.js"></script>

<div class="container">
	<br><br>
	<div class="row justify-content-center">
		<div class="col-lg-7 col-md-8 col-sm-12">
			<form action="#" class="row">
				<div class="form-group col-lg-9 col-md-9 col-sm-12">
					<label for="acctno">Account Number</label>
			      	<input type="text" name="acctno" class="form-control" id="acctno">
				</div>
				<div class="col-lg-3 col-md-3 col-sm-12">
					<label id="loadbar-add-accnt" for="verify-add">...</label><br>
					<a href="#" class="btn btn-warning" id="verify-add"><i class="fa fa-search"> </i> Verify</a>
				</div>
			</form>

			<!-- SHOWABLE/HIDABLE -->
			<div id="verified-accnt-data" class="hide">
				<div class="card">
					<div class="card-header">
						<span><strong><i class="fa fa-check-circle teal"> </i> Account Found!</strong></span>
					</div>
					<div class="card-body">
						<table class="table table-condensed">
							<tr>
								<td>Name</td>
								<th id="accnt-name"></th>
							</tr>
							<tr>
								<td>Address</td>
								<th id="accnt-address"></th>
							</tr>
							<tr>
								<td>Account Number</td>
								<th id="accnt-no"></th>
							</tr>
						</table>
						
						<div class="spinner-border text-warning hide" role="status" id="loadbar-request">
						  <span class="sr-only">Loading...</span>
						</div>

						<a href="#" class="btn btn-warning btn-sm pull-right" id="request-add-button"><i class="fa fa-plus-circle"> </i> Request Add</a>
												
					</div>
				</div>
				<br>
				<p><i>Typically, requesting for an additional account takes only a day UNLESS it's a holiday or weekend. <span style="color: red">NOTE</span> that BOHECO I will only grant your request if the account is owned by you and not someone else's.</i></p>
			</div>
			
		</div>
	</div>

	<!-- ACCOUNT NOT FOUND -->
    <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="accnt-not-found">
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
              <h3 class="text-center red">Account not found!</h3><br>

              <p style="padding-left: 20%; padding-right: 20%;">Make sure you're already a registered consumer of BOHECO I. If you are then make sure you're supplying your correct account number before proceeding.</p>
              <br>
              <br>
            </div>                  
          </div>
        </div>
      </div>
    </div>

   <!-- REQUEST SUCCESS MODAL -->
    <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="request-successful-modal">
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
              <h3 class="text-center teal">Request Sent!</h3>
              <br>

              <p style="padding-left: 20%; padding-right: 20%;">Your request will be verified today. You will be notified once your request has been granted or not. Please do check your notifications regularly.</p>
              <br>
              <a href="home.php" class="btn btn-sm btn-teal">Back to Home</a>
              <br>
            </div>                  
          </div>
        </div>
      </div>
    </div>
</div>

<?php include 'footer.php' ?>