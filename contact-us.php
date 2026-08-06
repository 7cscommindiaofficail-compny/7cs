<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    
    <!-- Stylesheets -->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link
        href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&amp;family=Teko:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet">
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
    </style>
    
</head>

<body>

        <?php include_once "./header.php"; ?>


       <?php include_once "./header-slider.php"; ?>

 <!--Get Quote Section-->
        <section class="get-quote-two get-quote-two__one-page" id="contact">
            <div class="auto-container">
                <div class="row clearfix">
                    <!--Left Column-->
                    <div class="left-col col-lg-6 col-md-12 col-sm-12">
                        <div class="inner">
                            <div class="sec-title">
                                <h2>We are always here to help you<span class="dot">.</span></h2>
                            </div>
                            <div class="text">Transforming brands with expert merchandising, retail branding, signages, and event solutions.<br>
Fill out the form to connect with 7CS Communication — where your vision meets our creativity.</div>
                            <div class="info">
                                <ul>
                                    <li class="address">
                                        <span class="icon flaticon-pin-1"></span>
                                        <strong>Visit Us</strong>
                                        33/33A, 3rd & 4th floor, Block C, Rama Road, Opposite Apollo Cradle Hospital, Near Kirti Nagar Metro Station, New Delhi - 110015
                                    </li>
                                    <li>
                                        <span class="icon flaticon-email-2"></span>
                                        <strong>Email address</strong>
                                        <a href="mailto:info@7cs.in">info@7cs.in</a>
                                    </li>
                                    <li>
                                        <span class="icon flaticon-call"></span>
                                        <strong>Call now</strong>
                                        <a href="tel:9990175000">+91 999 017 5000</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!--Right Column-->
                    <div class="right-col col-lg-6 col-md-12 col-sm-12">
                        <div class="inner">
                            <div class="form-box">
                                <div class="default-form">
                                    <form method="POST" action="contact-us-backend.php" id="contact-form">
                                        <div class="row clearfix">
                                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                                <div class="field-inner">
                                                    <input type="text" name="name" value="" placeholder="Your Name"
                                                        required="">
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                                <div class="field-inner">
                                                    <input type="email" name="email" value=""
                                                        placeholder="Email Address" required="">
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                                <div class="field-inner">
                                                    <input type="text" name="phone" value="" placeholder="Phone Number"
                                                        required="">
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                                <div class="field-inner">
                                                    <input type="text" name="subject" value="" placeholder="Subject"
                                                        required="">
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                                <div class="field-inner">
                                                    <textarea name="message" placeholder="Write Message"
                                                        required=""></textarea>
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                                <button class="theme-btn btn-style-one">
                                                    <i class="btn-curve"></i>
                                                    <span class="btn-title">Send message</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <div class="map-section map-section__one-page">
            <div class="map-container">
                <iframe class="map-iframe"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4189.327866072427!2d77.14910567604647!3d28.660210782822254!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d04bf17253117%3A0x8510010f48b09222!2s7CS%20Communication%20Pvt.%20Ltd.!5e1!3m2!1sen!2sin!4v1748002953559!5m2!1sen!2sin"
                    style="border:0;" aria-hidden="false" tabindex="0"></iframe>
            </div>
        </div>

        <?php include_once "./footer.php"; ?>


</body>
</html>
