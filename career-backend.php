
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-FP2117KM9T"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-FP2117KM9T');
    </script>
<?php
    include_once './conn.php';
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
        $secretKey = "6LfRTn0rAAAAAPVmXkQzEpteHwrOZgmgNY5R57NI";
        $captcha = $_POST['g-recaptcha-response'];
    
        if (!$captcha) {
            die("Please verify the reCAPTCHA.");
        }
    
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => $secretKey,
            'response' => $captcha,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
        $response = curl_exec($ch);
        curl_close($ch);
    
        $responseData = json_decode($response);
    
        if (!$responseData->success) {
            die("reCAPTCHA verification failed. Please try again.");
        }
    
        $name = mysqli_real_escape_string($conn, htmlspecialchars($_POST['name']));
        $email = mysqli_real_escape_string($conn, htmlspecialchars($_POST['email']));
        $profile = mysqli_real_escape_string($conn, htmlspecialchars($_POST['profile']));
        $message = mysqli_real_escape_string($conn, htmlspecialchars($_POST['message']));
    
        $resumePath = '';
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
            $uploadDir = 'resume/';
            $resumeFile = basename($_FILES['resume']['name']);
            $resumePath = $uploadDir . $resumeFile;
            move_uploaded_file($_FILES['resume']['tmp_name'], $resumePath);
        }
    
        $sql = "INSERT INTO resume (name, email, profile, resume, message) 
                VALUES ('$name', '$email', '$profile', '$resumePath', '$message')";
        if (!mysqli_query($conn, $sql)) {
            die("Database error: " . mysqli_error($conn));
        }
    
        $to = "rajesh.gupta@7cs.in";
        $subject = "New Resume Submission - $profile";
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: $name <$email>\r\n";
        
    
        $body = "
            <h3>New Resume Submission Details:</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Profile:</strong> $profile</p>
            <p><strong>Message:</strong> $message</p>
            <p><strong>Resume:</strong> <a href='https://7cs.in/$resumePath' target='_blank'>Download Resume</a></p>
        ";
    
        if (mail($to, $subject, $body, $headers)) {
            echo "<script>alert('Form submitted successfully!'); window.location.href='index.php';</script>";
        } else {
            echo "Email sending failed.";
        }
    }
?>
