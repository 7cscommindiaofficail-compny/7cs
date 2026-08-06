<?php
$title = "How to make blog?";
$date = "2025-07-09";
$image = "blog/blog_image/img_686e3e59b98d7.webp";
$description = <<<DESC
<p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of &quot;de Finibus Bonorum et Malorum&quot; (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, &quot;Lorem ipsum dolor sit amet..&quot;, comes from a line in section 1.10.32.</p>\r\n
DESC;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <link rel="shortcut icon" href="../images/favicon/insignia.png" type="image/x-icon" sizes="32x32">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	
    
	<meta name="keywords" content="IT, Technology, online bussines, Ecommerce, Shop,Digital Marketing">
	
	<meta name="description" content="Andeo - Hosting Service HTML5 Template for all kinds of IT, Technology, online bussines, Ecommerce, Shop,website ,Digital Marketing">
      	
    <title><?php echo $title; ?></title>
    <!-- Main style sheet -->
    <link href="https://7cscommunication.com/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/fontawesome-all.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/owl.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/flaticon.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/linoor-icons-2.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/animate.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/jquery-ui.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/hover.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/custom-animate.css" rel="stylesheet">
    <link rel="stylesheet" href="https://7cscommunication.com/css/jarallax.css">
	<link rel="stylesheet" type="text/css" href="https://7cscommunication.com/css/style.css" media="all">
	<!-- responsive style sheet -->
	<link rel="stylesheet" type="text/css" href="https://7cscommunication.com/css/responsive.css" media="all">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        h1 {
            font-size: 48px;
            line-height: 64px;
        }
        .preloader
        {
            display:none;
        }
    </style>
</head>
<body>
            <?php include_once '../header.php'; ?>
            
            <div class="top-aside tran3s wow fadeInUp">
				<div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasTop" aria-labelledby="offcanvasTop">
					<div class="offcanvas-header">
						<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
					</div>
					<div class="offcanvas-body">
						<div class="search-wrap">
							<form>
								<input type="text" class="main-search-input" placeholder="Search Your Keyword...">
							</form>
						</div>
					</div>
				</div>
			</div>
            
            <?php include_once "../sidenavbar.php"; ?>
            
            
            <div class="banner-about tran5s wow fadeInUp" style="background: linear-gradient(90deg, #7B7B7B 0%, rgba(84, 81, 81, 0.73) 23.44%, rgba(27, 25, 25, 0.00) 100%), url('https://7cscommunication.com/blog/dashboard/<?php echo $image; ?>') center center no-repeat;">
                <div class="container pt-286 pb-170 md-pt-150 md-pb-90">
                    <div class="row d-flex align-items-center">
                        <div class="text-center">
                            <h2 class="h2 mb-20 md-mb-10 position-relative">Our Recent Blog</h2>
                            <p class=""><a href="#" class="">Home - Blog</a></p>
                        </div>
                    </div>
                </div>
            </div>
            
            
  <div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1><?php echo $title; ?></h1>
            <p><strong>Date:</strong> <?php echo $date; ?></p>
            <img src="https://7cscommunication.com/blog/<?php echo $image; ?>" class="img-fluid mb-3" alt="Blog Image">
            <div>
              <p><?php echo nl2br($description); ?></p>
            </div>
        </div>
            <div class="col-lg-4">
                <?php include_once "../../searchbar-for-all-blog.php"; ?>
            </div>
        </div>
    </div>
   
   
            
   <?php include_once '../footer.php'; ?>
            
    <button class="scroll-top">
            <i class="bi bi-arrow-up-short"></i>
    </button>
            
    <script src="https://7cscommunication.com/blog/vendor/jquery.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/circle-progress.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/slick/slick.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/jquery.counterup.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/jquery.sidebar.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/jquery.waypoints.min.js"></script>
    <script src="https://7cscommunication.com/blog/js/jquery.magnific-popup.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/nice-select/jquery.nice-select.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/wow.min.js"></script>
    
    <script src="https://7cscommunication.com/blog/js/theme.js"></script>
 
            
</body>
</html>