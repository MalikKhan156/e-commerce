<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

$admin_session = $_SESSION['admin_email'];
$get_admin = "SELECT * FROM admins WHERE admin_email='$admin_session'";
$run_admin = mysqli_query($con, $get_admin);
$row_admin = mysqli_fetch_array($run_admin);

$admin_name = $row_admin['admin_name'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <!-- Font Awesome Kit -->
    <script src='https://kit.fontawesome.com/a076d05399.js'></script>
</head>
<body>

<div id="wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row" style="margin-top: 40px;">
                <div class="col-md-6 col-md-offset-3">
                    <div class="panel panel-primary">
                        <div class="panel-heading text-center">
                            <h3>Forgot Password</h3>
                            <p>Enter your email to reset your password</p>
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
                    <?php
                    if (isset($_POST['reset'])) {
                        $email = $_POST['email'];

                        $check_email = "SELECT * FROM customers WHERE customer_email='$email'";
                        $run_check = mysqli_query($con, $check_email);
                        $count = mysqli_num_rows($run_check);

                        if ($count == 0) {
                            echo "<script>alert('Email not found in our records');</script>";
                        } else {
                            $token = bin2hex(random_bytes(20));
                            $update_token = "UPDATE customers SET reset_token='$token' WHERE customer_email='$email'";
                            mysqli_query($con, $update_token);

                            $reset_link = "http://yourdomain.com/reset_password.php?email=$email&token=$token";

                            echo "<script>alert('Reset link has been sent to your email');</script>";
                            echo "<script>console.log('Reset link: $reset_link');</script>";
                            // mail($email, "Password Reset", "Click this link to reset your password: $reset_link");
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

</body>
</html>
