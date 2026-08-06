<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Toothsi</title>
    <meta name="description" content="Prashi Solution is the best digital agency offering web development, SEO, branding, and marketing solutions to grow your business online." />
    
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
    
   
    <!-- Lightbox2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />

    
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
        .imageadjust
        {
            width:100%;
            height:auto;
        }
        .imageadjust {
            width: 100%;
            height: auto;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .imageadjust:hover {
            transform: scale(1.05);
        }
        .call-to-section
        {
            display:none;
        }
    </style>
    
</head>

<body>
        <?php include_once "./conn.php"; ?>
    
        <?php include_once "./header-other.php"; ?>


        <img src="Work Showcase.webp"style="width:100%;height:auto;margin-top:114px;">
    
        <div class="container mt-5 mb-5"> 
            <div class="row">
                <h3>Wonderful Indonasia</h3>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/1.webp" data-lightbox="gallery">
                        <img src="indonasia/1.webp" class="imageadjust">
                    </a>
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/2.webp" data-lightbox="gallery">
                        <img src="indonasia/2.webp" class="imageadjust">
                    </a>
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/3.webp" data-lightbox="gallery">
                        <img src="indonasia/3.webp" class="imageadjust">
                    </a>
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/4.webp" data-lightbox="gallery">
                        <img src="indonasia/4.webp" class="imageadjust">
                    </a>
                    
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/5.webp" data-lightbox="gallery">
                        <img src="indonasia/5.webp" class="imageadjust">
                    </a>
                    
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/6.webp" data-lightbox="gallery">
                        <img src="indonasia/6.webp" class="imageadjust">
                    </a>
                    
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/7.webp" data-lightbox="gallery">
                        <img src="indonasia/7.webp" class="imageadjust">
                    </a>
                    
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/8.webp" data-lightbox="gallery">
                        <img src="indonasia/8.webp" class="imageadjust">
                    </a>
                    
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/9.webp" data-lightbox="gallery">
                        <img src="indonasia/9.webp" class="imageadjust">
                    </a>
                    
                </div>
                <div class="col-lg-4 mb-4">
                    <a href="indonasia/10.webp" data-lightbox="gallery">
                        <img src="indonasia/10.webp" class="imageadjust">
                    </a>
                    
                </div>
                
            </div>
        </div>


                        
                        
               <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content bg-transparent border-0">
                      <div class="modal-body p-0">
                        <img id="lightboxImage" src="" class="w-100 rounded-3">
                      </div>
                    </div>
                  </div>
                </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showImage(src) {
        document.getElementById('lightboxImage').src = src;
    }
</script>    



        
    <?php include_once"./footer.php";  ?>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

</body>
</html>