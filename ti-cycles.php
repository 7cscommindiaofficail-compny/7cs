<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>7cscommunication</title>
    
    <!-- Stylesheets -->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&amp;family=Teko:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/fontawesome-all.css" rel="stylesheet">
    <link href="css/owl.css" rel="stylesheet">
    <link href="css/flaticon.css" rel="stylesheet">
    <link href="css/linoor-icons-2.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/jquery-ui.css" rel="stylesheet">
    <link href="css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="css/hover.css" rel="stylesheet">
    <link href="css/custom-animate.css" rel="stylesheet">
    <link rel="stylesheet" href="css/jarallax.css">
    <link href="css/style.css" rel="stylesheet">
    <!-- rtl css -->
    <link href="css/rtl.css" rel="stylesheet">
    <!-- Responsive File -->
    <link href="css/responsive.css" rel="stylesheet">

    <!-- Color css -->
    <link rel="stylesheet" id="jssDefault" href="css/colors/color-default.css">

    <link rel="shortcut icon" href="signiya.png" id="fav-shortcut" type="image/x-icon">
    <link rel="icon" href="top-logo.webp" id="fav-icon" type="image/x-icon">

    <!-- Responsive Settings -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    
    
    <!--google search console-->
        <meta name="google-site-verification" content="wRh3EX1vW6iisjWfX34IF152nVgLKjY9TS-AUbeIJyc" />
        
    <!--End google search console-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    
    
    <style>
        @keyframes rotateIcon {
          0%   { bottom:35px;}
          100% { bottom:45px;}
        }
        .company-gallery {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }
        .companylogo {
            border-radius: 8px;
            transition: transform 0.3s;
        }
        .companylogo:hover {
            transform: scale(1.05);
        }
        .privacy_policy {
            width: 100%;
            height: auto;
            margin-top: 6.5%;
        }
    </style>
    
</head>

<body>
        <?php include_once "./conn.php"; ?>
    
        <?php include_once "./header-other.php"; ?>


       <img src="Case Studies.webp" class="privacy_policy">



        <!--About Section-->
        <div class="container mt-5 mb-5">
            <div class="row">
                <div class="col-lg-8">
                    <?php
                        $sql="select * from portfolio where heading='TI Cycles'";
                        
                        $result=mysqli_query($conn, $sql);
                        
                        if($row=mysqli_fetch_assoc($result))
                        {
                            ?>
                            
                                <h2 class="mb-2"><?php echo $row["title"]; ?></h2>
                                
                                <h5><?php echo $row["subtitle"]; ?></h5>
                                <img src="<?php echo $row['image']; ?>" class="img-responsive">
                                <p>
                                    <?php echo $row["description"]; ?>
                                </p>
                            
                            <?php
                        }
                    
                    ?>
                </div>
                <div class="col-lg-4">
                    
                    <?php include_once"./case-studies-sidebar.php"; ?>
                    
                </div>
            </div>
        </div>
                        
                        
                        
                   



        
    <?php include_once"./footer.php";  ?>

       

</body>
</html>