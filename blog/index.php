<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>7cscommunication</title>
    
    <!-- Stylesheets -->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&amp;family=Teko:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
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
    <link href="https://7cscommunication.com/css/style.css" rel="stylesheet">
    <!-- rtl css -->
    <link href="https://7cscommunication.com/css/rtl.css" rel="stylesheet">
    <!-- Responsive File -->
    <link href="https://7cscommunication.com/css/responsive.css" rel="stylesheet">

    <!-- Color css -->
    <link rel="stylesheet" id="jssDefault" href="https://7cscommunication.com/css/colors/color-default.css">

    <link rel="shortcut icon" href="../signiya.png" id="fav-shortcut" type="image/x-icon">
    <link rel="icon" href="../top-logo.webp" id="fav-icon" type="image/x-icon">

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
        .preloader
        {
            display:none;
        }
        .d-block{
            margin-top:114px;
        }
    </style>
	</head>

	<body>
		
		<?php include_once './dashboard/conn.php';?>
		<?php include_once './header.php'; ?>
		 
        <?php
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
        ?>
			
			<!-- Bootstrap 5 Carousel -->
                <div id="blogCarousel" class="carousel slide" data-bs-ride="carousel">
                  <div class="carousel-inner">
                    <?php
                      $sqlss = "SELECT image FROM blogsection";
                      $rs = mysqli_query($conn, $sqlss);
                      $active = true;
                      while($ro = mysqli_fetch_array($rs)) {
                    ?>
                      <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                        <img src="https://7cscommunication.com/blog/<?php echo $ro['image']; ?>" class="d-block w-100" alt="Blog Image">
                      </div>
                    <?php
                        $active = false;
                      }
                    ?>
                  </div>
                
                  <!-- Carousel Controls -->
                  <!--<button class="carousel-control-prev" type="button" data-bs-target="#blogCarousel" data-bs-slide="prev">-->
                  <!--  <span class="carousel-control-prev-icon" aria-hidden="true"></span>-->
                  <!--  <span class="visually-hidden">Previous</span>-->
                  <!--</button>-->
                  <!--<button class="carousel-control-next" type="button" data-bs-target="#blogCarousel" data-bs-slide="next">-->
                  <!--  <span class="carousel-control-next-icon" aria-hidden="true"></span>-->
                  <!--  <span class="visually-hidden">Next</span>-->
                  <!--</button>-->
                </div>

			
			
			<!-- RIGHT GRID  ASIDE -->
            <!-- ==========================aside start ==================================================-->

            <!--================================banner section start ===========================  -->
            <section class="blog section-padding">
                <div class="container mt-5 mb-5">
                    <div class="row">
                        <!-- Blog Posts Area -->
                        <div class="col-lg-8 col-md-12">
                            <?php
                                include_once "./dashboard/conn.php";

                                $limit = 2;
                                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                if ($page <= 0) $page = 1;

                                $offset = ($page - 1) * $limit;

                                $countQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM blogsection");
                                $totalRow = mysqli_fetch_assoc($countQuery);
                                $totalPages = ceil($totalRow['total'] / $limit);

                                $postQuery = mysqli_query($conn, "SELECT * FROM blogsection ORDER BY id DESC LIMIT $offset, $limit");

                                while ($row = mysqli_fetch_assoc($postQuery)) {
                                    ?>
                                        
                                                <div class="item">
                                                    <a href="https://7cscommunication.com/blog/blog/<?php echo htmlspecialchars($row['slug']); ?>" class="arrow">
                                                    <img src="https://7cscommunication.com/blog/<?php echo $row['image']; ?>" class="img-fluid" alt="">
                                                    <div class="bottom-fade"></div>
                                                    <div class="title">
                                                        <h4><?php echo htmlspecialchars($row["title"]); ?></h4> 
                                                    </div>
                                                    </a>
                                                   
                                                </div>
                                           
                                    <?php 
                                    } 
                                    ?>

                                    <!-- Pagination -->
                                    <div class="row">
                                        <div class="col-md-12 text-center mb-30">
                                            <ul class="pagination-wrap">
                                                <?php if ($page > 1): ?>
                                                    <li><a href="?page=<?php echo ($page - 1); ?>">Prev</a></li>
                                                <?php endif; ?>
                                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                                    <li><a href="?page=<?php echo $i; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a></li>
                                                <?php endfor; ?>
                                                <?php if ($page < $totalPages): ?>
                                                    <li><a href="?page=<?php echo ($page + 1); ?>">Next</a></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sidebar Area -->
                                <div class="col-lg-4 col-md-12">
                                    <div class="right-blog pl-160">
                                        <!-- Search Box -->
                                        <div class="blog-search mb-40">
                                            <div class="col-md-12">
                                                <div class="widget search">
                                                    <form>
                                                        <input type="text" name="search" placeholder="Type here ..." class="form-control">
                                                        <button type="submit"><i class="ti-search" aria-hidden="true"></i></button>
                                                    </form>
                                                    <div id="searchResults"></div>
                                                </div>
                                            </div>
                                        </div>
        
                                        <!-- Categories -->
                                        <div class="col-md-12">
                                            <div class="blog-categ mb-30">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        <h6>Recent Posts</h6>
                                                    </div>
                                                        <ul class="recent list-unstyled">
                                                          <?php
                                                            $latest = mysqli_query($conn, "SELECT * FROM blogsection ORDER BY id DESC LIMIT 5");
                                                            while ($post = mysqli_fetch_assoc($latest)) {
                                                          ?>
                                                            <li class="d-flex align-items-center mb-3">
                                                              <div class="thum me-2">
                                                                <a href="blog/<?php echo htmlspecialchars($post['slug']); ?>">
                                                                  <img src="https://7cscommunication.com/blog/<?php echo $post['image']; ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($post['title']); ?>" style="width: 60px; height: 60px; object-fit: cover;">
                                                                </a>
                                                              </div>
                                                              <div class="post-title">
                                                                <a href="blog/<?php echo htmlspecialchars($post['slug']); ?>" class="text-decoration-none">
                                                                  <?php echo htmlspecialchars($post["title"]); ?>
                                                                </a>
                                                              </div>
                                                            </li>
                                                          <?php } ?>
                                                        </ul>
                                                </div>
                                            </div>
                                        
                                            
                                            <div class="col-md-12">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        <h6>Categories</h6>
                                                    </div>
                                                    <ul>
                                                        <?php 
                                                        $sql = "SELECT categories, COUNT(*) as count FROM blogsection GROUP BY categories";
                                                        $res1 = mysqli_query($conn, $sql);
            
                                                        while ($row1 = mysqli_fetch_assoc($res1)) {
                                                            ?>
                                                            <li>
                                                                <a href="?category=<?php echo urlencode($row1['categories']); ?>">
                                                                    <i class="ti-angle-right"></i>
                                                                    <?php echo htmlspecialchars($row1["categories"]) . " (" . $row1["count"] . ")"; ?>
                                                                </a>
                                                            </li>
                                                            <?php
                                                        }
                                                        ?>
                                                        
            
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        <h6>Tags</h6>
                                                    </div>
                                                    <ul class="tags">
                                                        <?php 
                                                            $sql = "SELECT tags, COUNT(*) as count FROM blogsection GROUP BY tags";
                                                            $res1 = mysqli_query($conn, $sql);
            
                                                            while ($row1 = mysqli_fetch_assoc($res1)) {
                                                                ?>
                                                                <li>
                                                                    <a href="?tags=<?php echo urlencode($row1['tags']); ?>">
                                                                        <?php echo htmlspecialchars($row1["tags"]) . " (" . $row1["count"] . ")"; ?>
                                                                    </a>
                                                                </li>
                                                                <?php
                                                            }
                                                        ?>
            
                                                    </ul>
                                                </div>
                                            </div>
                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </section>

	
        <!--================================blog-page end ===========================  -->


        <!--================================ Footer start ===========================  -->

            <?php include_once './footer.php'; ?>

        
    </body>
</html>