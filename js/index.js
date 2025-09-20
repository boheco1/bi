$parentIp = config.parentIp;
$ping = config.ping;
$testCon = config.testCon;

$(document).ready(function() {
	// $.ajax({
	// 	url	: $parentIp + $ping,
	// 	success : function(parsedData) {
	// 		window.location.href  = "home.php";
	// 	},
	// 	error : function(message) {
	// 		window.location.href = $parentIp + $ping;
	// 	}
	// });
	window.location.href  = "home.php";
});