<?php
session_start();
include_once "./conn.php";

if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true || !isset($_SESSION["email"])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION["email"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $enteredOtp = htmlspecialchars(trim($_POST["otp"]));

    $sql = "SELECT otp FROM bloglogin WHERE email='$email'";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);

    if ($row && $row['otp'] == $enteredOtp) {
        echo "<div class='alert alert-success'>OTP Verified Successfully!</div>";
        $_SESSION["login"] = true;
        $_SESSION["email"] = $email;

        echo "<script>window.location.href='index.php';</script>";
        
    } else {
        echo "<div class='alert alert-danger'>Invalid OTP. Please try again.</div>";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>OTP Verification</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-lg-5">
        <div class="card p-4">
          <h4 class="text-center">Enter OTP</h4>
          <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
            <input type="text" name="otp" class="form-control mb-3" placeholder="Enter OTP here" required />
            <input type="submit" value="Verify OTP" class="btn btn-primary btn-block">
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
