<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-FP2117KM9T"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-FP2117KM9T');
</script>

<?php
include_once "./conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $companyname = htmlspecialchars($_POST["companyname"]);
    $choosebrand = htmlspecialchars($_POST["choosebrand"]);

    // ✅ Insert into Database (Secure)
    $stmt = $conn->prepare("INSERT INTO popupemail (name, email, phone, companyname, choosebrand) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $companyname, $choosebrand);

    if ($stmt->execute()) {
        // ✅ Admin Notification Email
        $admin_email = "rajesh.gupta@7cs.in";
        $subject_admin = "New Form Submission - $choosebrand";
        $message_admin = "
            <h3>New Enquiry Received</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Company Name:</strong> $companyname</p>
            <p><strong>Brand:</strong> $choosebrand</p>
        ";
        $headers_admin = "MIME-Version: 1.0\r\n";
        $headers_admin .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers_admin .= "From: 7CS Communication <info@7cs.in>\r\n";
        $headers_admin .= "From: $name <$email>\r\n";


        mail($admin_email, $subject_admin, $message_admin, $headers_admin);

        // ✅ User Confirmation Email
        $subject_user = "Thank You for Your Submission";
        $message_user = "
            <h3>Thank You, $name!</h3>
            <p>We have received your enquiry regarding <strong>$choosebrand</strong>.</p>
            <p>Our team will contact you shortly.</p>
            <p>Thank you,<br>7C'S Communication Team</p>
        ";
        $headers_user = "MIME-Version: 1.0\r\n";
        $headers_user .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers_user .= "From: 7CS Communication <info@7cs.in>\r\n";

        mail($email, $subject_user, $message_user, $headers_user);

        echo "<script>
        window.location.href='index.php';
        </script>";
    } else {
        echo "Database error: " . $stmt->error;
    }
}
?>
