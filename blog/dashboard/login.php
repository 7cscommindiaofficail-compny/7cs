<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';

session_start();
include_once "./conn.php";

$f = 2;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, htmlspecialchars($_POST["email"]));
    $password = mysqli_real_escape_string($conn, htmlspecialchars($_POST["password"]));
    $otp = mt_rand(100000, 999999);

    $sql = "SELECT * FROM bloglogin WHERE email='$email'";
    $res = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($res)) {
        if ($row['password'] === $password) {

            $f = 1;

            $updateOtp = "UPDATE bloglogin SET otp='$otp' WHERE email='$email'";
            mysqli_query($conn, $updateOtp);

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'ranjeetff1@gmail.com';
                $mail->Password   = 'hzek ifie fuzh rydw'; 
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('ranjeetff1@gmail.com', 'Ranjeet Kumar');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'OTP Verification';
                $mail->Body    = "Your OTP for login is <strong>$otp</strong>";

                $mail->send();
            } catch (Exception $e) {
                echo 'Mailer Error: ' . $mail->ErrorInfo;
                exit;
            }

            $_SESSION["login"] = true;
            $_SESSION["email"] = $email;

            echo "<script>window.location.href='otp_verification.php';</script>";
            exit;
        } else {
            $f = 0;
        }
    } else {
        $f = 0;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <style>
    body { background-color: azure; }
    label { font-weight: 600; }
    form { padding: 25px; }
    span { color: red; }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-5">
      <div class="card p-3">
        <?php if($f === 0): ?>
          <div class="alert alert-danger">Wrong Email or Password</div>
        <?php endif; ?>
        <h3 class="text-center">Log In</h3>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" onsubmit="return Myfunction()">
          <label>Email</label> <span id="spanemail"></span>
          <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email"><br>
          <label>Password</label> <span id="spanpassword"></span>
          <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password"><br>
          <input type="submit" value="Log In" class="btn btn-primary">
        </form>
      </div>
    </div>
  </div>
</div>

<script>
    function Myfunction() {
      var email = document.getElementById("email").value.trim();
      var password = document.getElementById("password").value.trim();
      var valid = true;

      document.getElementById("spanemail").textContent = "";
      document.getElementById("spanpassword").textContent = "";

      if (email === "") {
        document.getElementById("spanemail").textContent = " *Email is required";
        valid = false;
      }
      if (password === "") {
        document.getElementById("spanpassword").textContent = " *Password is required";
        valid = false;
      }

      return valid;
    }
</script>
</body>
</html>