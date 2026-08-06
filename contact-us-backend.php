<?php
include_once "./conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ✅ reCAPTCHA Verification
    // $secretKey = "6LfRTn0rAAAAAPVmXkQzEpteHwrOZgmgNY5R57NI";
    // $captcha = $_POST['g-recaptcha-response'];

    // if (!$captcha) {
    //     die("Please verify the reCAPTCHA.");
    // }

    // $url = 'https://www.google.com/recaptcha/api/siteverify';
    // $data = [
    //     'secret' => $secretKey,
    //     'response' => $captcha,
    //     'remoteip' => $_SERVER['REMOTE_ADDR']
    // ];

    // $ch = curl_init();
    // curl_setopt($ch, CURLOPT_URL, $url);
    // curl_setopt($ch, CURLOPT_POST, true);
    // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // $response = curl_exec($ch);
    // curl_close($ch);

    // $responseData = json_decode($response);
    // if (!$responseData->success) {
    //     die("reCAPTCHA verification failed. Please try again.");
    // }

    // ✅ Collect & Sanitize Data
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $subject = mysqli_real_escape_string($conn, $_POST["subject"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

    // ✅ Save to Database
    $sql = "INSERT INTO contactus (`name`, `email`, `phone`, `subject`, `message`) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        // ✅ Email Message
        $email_body = "
            Hi <strong>$name</strong>,<br><br>
            Thanks for contacting us. We received your message:<br><br>
            <strong>$subject</strong><br><br>
            We'll get back to you shortly.<br><br>

            <table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse;'>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Subject</th>
                    <th>Message</th>
                </tr>
                <tr>
                    <td>$name</td>
                    <td>$email</td>
                    <td>$phone</td>
                    <td>$subject</td>
                    <td>$message</td>
                </tr>
            </table>
        ";

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: info@7cs.in\r\n";

        $admin_email = "info@7cs.in";

        // ✅ Send Email to Admin
        $admin_mail_sent = mail($admin_email, "New Contact Form Submission", $email_body, $headers);

        // ✅ Send Email to User (if provided)
        if (!empty($email)) {
            mail($email, "Thank you for contacting us", $email_body, $headers);
        }

        if ($admin_mail_sent) {
            echo "<script>alert('Message has been sent successfully.'); window.location.href='./index.php';</script>";
        } else {
            echo "<script>alert('Failed to send email to admin.');</script>";
        }
    } else {
        echo "<script>alert('Database Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>
