<?php
include("includes/db.php");
?>

<!DOCTYPE html>
<html>
<head>
	<title>Forgot Password</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>
<div class="container" style="margin-top: 80px; max-width: 500px;">
	<div class="panel panel-primary">
		<div class="panel-heading text-center">
			<h3>Forgot Password</h3>
		</div>
		<div class="panel-body">
			<form method="post">
				<div class="form-group">
					<label>Email Address</label>
					<input type="email" name="email" class="form-control" required>
				</div>
				<button type="submit" name="reset" class="btn btn-primary btn-block">Send Reset Link</button>
			</form>
		</div>
	</div>
</div>
</body>
</html>

<?php
if (isset($_POST['reset'])) {
	$email = mysqli_real_escape_string($con, $_POST['email']);
	$check = mysqli_query($con, "SELECT * FROM customers WHERE customer_email='$email'");
	if (mysqli_num_rows($check) == 1) {
		$token = bin2hex(random_bytes(50));
		$expires = date("Y-m-d H:i:s", strtotime("+30 minutes"));
		mysqli_query($con, "UPDATE customers SET reset_token='$token', token_expire='$expires' WHERE customer_email='$email'");
		
		$link = "http://yourdomain.com/reset_password.php?email=$email&token=$token";
		
		// Use mail() in production
		echo "<script>alert('Reset link sent. Check your email.');</script>";
		echo "<script>console.log('Reset Link: $link');</script>";
	} else {
		echo "<script>alert('Email not registered');</script>";
	}
}
?>
