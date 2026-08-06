<?php

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $email= htmlspecialchars($_POST["email"]);
        include_once "./conn.php";
        $sql="insert into subscriptionform (email) values ('$email')";
        if(mysqli_query($conn, $sql))
        {
            header("Location:index.php");
            exit();
        }
    }

?>