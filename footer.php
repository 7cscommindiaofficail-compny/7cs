<!--Whatsapp widget · HTML-->
<!--Copy-->

<!-- WhatsApp Floating Button -->
<style>
    .whatsapp-float {
        position: fixed;
        bottom: 100px;
        right: 24px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .whatsapp-tooltip {
        background: #fff;
        color: #333;
        font-family: 'Rubik', sans-serif;
        font-size: 13px;
        font-weight: 500;
        padding: 8px 14px;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        white-space: nowrap;
        opacity: 0;
        transform: translateX(10px);
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .whatsapp-float:hover .whatsapp-tooltip {
        opacity: 1;
        transform: translateX(0);
    }

    .whatsapp-btn {
        width: 56px;
        height: 56px;
        background: #25D366;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.45);
        text-decoration: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: waBounce 2.5s infinite;
        position: relative;
    }

    .whatsapp-btn:hover {
        transform: scale(1.12);
        box-shadow: 0 6px 28px rgba(37, 211, 102, 0.6);
        animation: none;
    }

    .whatsapp-btn svg {
        width: 30px;
        height: 30px;
        fill: #fff;
    }

    /* Pulse ring */
    .whatsapp-btn::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 2px solid rgba(37, 211, 102, 0.5);
        animation: waPulse 2.5s infinite;
    }

    @keyframes waBounce {
        0%, 100% { transform: translateY(0); }
        50%       { transform: translateY(-6px); }
    }

    @keyframes waPulse {
        0%   { transform: scale(1);   opacity: 1; }
        70%  { transform: scale(1.4); opacity: 0; }
        100% { transform: scale(1.4); opacity: 0; }
    }

    /* Mobile adjustments */
    @media (max-width: 767px) {
        .whatsapp-float {
            bottom: 90px;
            right: 16px;
        }

        .whatsapp-btn {
            width: 50px;
            height: 50px;
        }

        .whatsapp-btn svg {
            width: 26px;
            height: 26px;
        }

        .whatsapp-tooltip {
            font-size: 12px;
            padding: 6px 12px;
        }
    }
</style>

<div class="whatsapp-float">
    <span class="whatsapp-tooltip">💬 How can we help you?</span>
    <a class="whatsapp-btn"
       href="https://wa.me/919990175000?text=Hello%2C%20How%20can%20I%20get%20help%3F"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat with us on WhatsApp">
        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <path d="M16.002 2C8.28 2 2 8.28 2 16.002c0 2.478.666 4.797 1.822 6.797L2 30l7.397-1.795A13.94 13.94 0 0016.002 30C23.72 30 30 23.72 30 16.002 30 8.28 23.72 2 16.002 2zm0 25.455a11.41 11.41 0 01-5.826-1.6l-.418-.247-4.392 1.065 1.1-4.277-.272-.44a11.39 11.39 0 01-1.747-6.954C4.78 9.15 9.87 4.545 16.002 4.545c3.02 0 5.857 1.177 7.99 3.314a11.23 11.23 0 013.463 7.99c0 6.233-5.09 11.606-11.453 11.606zm6.29-8.684c-.344-.172-2.035-1.004-2.35-1.119-.315-.115-.545-.172-.773.172-.23.344-.886 1.119-1.087 1.348-.2.23-.4.258-.744.086-.344-.172-1.452-.535-2.766-1.707-1.022-.912-1.712-2.038-1.912-2.383-.2-.344-.021-.53.15-.701.155-.154.344-.4.516-.6.172-.2.23-.344.344-.573.115-.23.058-.43-.029-.602-.086-.172-.773-1.863-1.059-2.551-.279-.67-.562-.579-.773-.59l-.659-.011c-.23 0-.6.086-.916.43-.315.344-1.2 1.177-1.2 2.868s1.229 3.328 1.4 3.557c.172.23 2.42 3.696 5.863 5.184.82.354 1.46.565 1.958.723.823.261 1.572.224 2.164.136.66-.099 2.035-.832 2.322-1.635.287-.803.287-1.491.2-1.635-.086-.143-.315-.23-.659-.4z"/>
        </svg>
    </a>
</div>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/686fabdfc9834e191674245f/1ivq3ep4a';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

<style>
    .modal {
  display: none;
  position: fixed;
  z-index: 999;
  padding-top: 100px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.6);
  z-index: 11111;
}

.modal-content {
  background: #fff;
  margin: auto;
  padding: 20px;
  border-radius: 10px;
  width: 90%;
  max-width: 500px;
  position: relative;
}

.close {
  position: absolute;
  right: 15px;
  top: 10px;
  font-size: 28px;
  cursor: pointer;
  z-index: 11;
}
</style>

<script>
function openModal() {
  document.getElementById("contactModal").style.display = "block";
}

function closeModal() {
  document.getElementById("contactModal").style.display = "none";
}

// Optional: Close modal on outside click
window.onclick = function(event) {
  var modal = document.getElementById("contactModal");
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>


    <div id="contactModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Contact Form</h2>
        <form action="popup-form-backend.php" method="post">
            <div class="form-group marginss">
                <input type="text" name="name" class="form-control" placeholder="Your Name">
            </div>
            <div class="form-group marginss">
                <input type="email" name="email" class="form-control" placeholder="Your Email">
            </div>
            <div class="form-group marginss">
                <input type="text" name="phone" class="form-control" placeholder="Your Phone Number">
            </div>
            <div class="form-group marginss">
                <input type="text" name="companyname" class="form-control" placeholder="Company Name">
            </div>
            <div class="form-group marginss">
                <select name="choosebrand" class="form-control">
                    <option value="">Select</option>
                    <option value="Retail Branding">Retail Branding</option>
                    <option value="Experiental Marketing">Experiental Marketing</option>
                    <option value="Brand Activation">Brand Activation</option>
                    <option value="Exhibition & Events">Exhibition & Events</option>
                    <option value="BTL Advertising">BTL Advertising</option>
                    <option value="Creative Designing & Video Animation">Creative Designing & Video Animation</option>
                </select>
            </div>
            <div class="form-group marginss">
                <input type="checkbox"required="true"> I consent to having this website store by submitted information so they can responsed to my enquiry
            </div>
            <div class="form-group marginss">
                <div class="g-recaptcha" data-sitekey="6LfRTn0rAAAAAKYcfU2xcrfPjfe8b3Fi4KzQgJiw"></div>
            </div>
            <div class="form-group text-center marginss">
                <input type="submit" class="btn btn-warning" value="Submit">
            </div>
        </form>
      </div>
    </div>

        <!-- Call To Section -->
        <section class="call-to-section">
            <div class="auto-container">
                <div class="inner clearfix">
                    <div class="shape-1 wow slideInRight" data-wow-delay="0ms" data-wow-duration="1500ms"></div>
                    <div class="shape-2 wow fadeInDown" data-wow-delay="0ms" data-wow-duration="1500ms"></div>
                    <h2>Let's Get <br><span>Your Project Started!</span></h2>
                    <div class="link-box">
                        <a class="theme-btn btn-style-two" href="javascript:void(0);" onclick="openModal()">
                            <i class="btn-curve"></i>
                            <span class="btn-title">Enquire Now</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Footer -->
        <footer class="main-footer">
            <div class="auto-container">
                <!--Widgets Section-->
                <div class="widgets-section">
                    <div class="row clearfix">

                        <!--Column-->
                        <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget logo-widget">
                                <div class="widget-content">
                                    <div class="logo">
                                        <a href="index.php"><img id="fLogo" src="logo (1).png" alt="" /></a>
                                    </div>
                                    <div class="text">7C’S Communication Pvt. Ltd. is a retail, experiential, and events agency, delivering end-to-end brand execution and activation solutions across India.


                                    </div>
                                        <ul class="social-links clearfix">
                                            <li><a href="https://www.linkedin.com/company/7cs-communication/"><span class="fab fa-linkedin-in"></span></a></li>
                                            <li><a href="https://www.instagram.com/7cs_india/"><span class="fab fa-instagram"></span></a></li>
                                            <li><a href="https://www.facebook.com/7CsCommunicationIndia"><span class="fab fa-facebook-square"></span></a></li>
                                            <li><a href="https://www.youtube.com/channel/UCcSIgOSIfIyZmg0uC6T5Fvg"><span class="fab fa-youtube"></span></a></li>
                                            <!--<li><a href="https://wa.me/919990175000"><span class="fab fa-whatsapp"></span></a></li>-->
                                        </ul>
                                </div>
                            </div>
                        </div>

                       
                        
                        <!--Column-->
                        <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget links-widget">
                                <div class="widget-content">
                                    <h6>Explore</h6>
                                    <div class="row clearfix">
                                        <div class="col-md-6 col-sm-12">
                                            <ul>
                                                <li><a href="index.php">Home</a></li>
                                                <li><a href="#about">About Us</a></li>
                                                <li><a href="#services">Services</a></li>
                                                <li><a href="career.php">Career</a></li>
                                                <!--<li><a href="blog">Blog</a></li>-->
                                                <li><a href="https://maps.app.goo.gl/ZcNagSFzL74XQySX8" id="contact">Location</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <ul>
                                                                                                <li><a href="blog.php">Blogs</a></li>

                                                <li><a href="faq.php">FAQ</a></li>
                                                <li><a href="terms-and-conditions.php">Terms & Conditions</a></li>
                                                <li><a href="privacy-policy.php">Privacy Policy</a></li>

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--Column-->
                        <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget info-widget">
                                <div class="widget-content">
                                    <h6>Contact</h6>
                                    <ul class="contact-info">
                                        <li class="address"><span class="icon flaticon-pin-1"></span> 33/33A, 3rd & 4th floor, Block C, Rama Road, Opposite Apollo Cradle Hospital, Near Kirti Nagar Metro Station, New Delhi - 110015</li>
                                        <li><span class="icon flaticon-call"></span><a href="https://wa.me/+919990175000">+91 999 017 5000</a></li>
                                        <li><span class="icon flaticon-email-2"></span><a href="mailto:info@7cs.in">info@7cs.in</a></li>
                                        <li><span class="icon flaticon-email-2"></span><a href="mailto:rajesh.gupta@7cs.in">rajesh.gupta@7cs.in</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        

                        <!--Column-->
                        <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget newsletter-widget">
                                <div class="widget-content">
                                    <h6>Newsletter</h6>
                                    <div class="newsletter-form">
                                        <form action="subscriber-form.php" method="POST">
                                            <div class="form-group clearfix">
                                                <input type="email" name="email" required="" placeholder="Email Address"
                                                    required="">
                                                <button type="submit" class="theme-btn"><span
                                                        class="fa fa-envelope"></span></button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="text">Sign up for our latest news & articles. We won’t give you spam
                                        mails.</div>
                                </div>
                            </div>
                        </div>
                        
                        
                        <div class="row">
                            <div class="col-lg-3 sepration">
                                <h6 style="font-size: 20px;color:rgba(255, 255, 255, 0.7)">Head Office</h6>
                                <p style="color:rgba(255, 255, 255, 0.7)!important">33/33A, 3rd & 4th floor, Block C, Rama Road, Opposite Apollo Cradle Hospital, Near Kirti Nagar Metro Station, New Delhi - 110015 &nbsp;&nbsp;<br><span class="icon flaticon-call" style="color:#ffaa17"></span> <a href="tel:+919911170751" class="telephone">+91-991-117-0751</a>, <br><span class="icon flaticon-call" style="color:#ffaa17"></span>, <a href="tel:+919990175000" class="telephone">+91-999-017-5000</a></p>
                                
                                <p style="color:#ffaa17"><span class="icon flaticon-email-2"></span> <a href="mailto:info@7cs.in" style="color:rgb(255 255 255 / 70%)">info@7cs.in</a></p>
                            </div>
                            <div class="col-lg-3 sepration">
                                <h6 style="font-size: 20px;color:rgba(255, 255, 255, 0.7)">Gurugram Office</h6>
                                <p style="color:rgba(255, 255, 255, 0.7)">The Hibiscuss, Tower 3, 7A Near Bani Square Sector-50, Gurugram, Haryana 122018 &nbsp;&nbsp;<br><span class="icon flaticon-call" style="color:#ffaa17"></span> <a href="tel:+919990175000" class="telephone">+91-999-017-5000</a></p>
                                <p style="color:#ffaa17"><span class="icon flaticon-email-2"></span> <a href="mailto:info@7cs.in" style="color:rgb(255 255 255 / 70%)">info@7cs.in</a></p>
                            </div>
                            <div class="col-lg-3 sepration">
                                <h6 style="color:rgba(255, 255, 255, 0.7);font-size:20px">Mumbai Office</h6>
                                <p style="color:rgba(255, 255, 255, 0.7)">B-305, Shephard Residency, Meetha Nagar, Goregaon West- 400063 <br><span class="icon flaticon-call" style="color:#ffaa17"></span> <a href="tel:+919990175000" class="telephone">+91-999-017-5000</a></p>
                                <p style="color:#ffaa17"><span class="icon flaticon-email-2"></span> <a href="mailto:info@7cs.in" style="color:rgb(255 255 255 / 70%)">info@7cs.in</a></p>
                            </div>
                            <div class="col-lg-3 sepration">
                                <h6 style="color:rgba(255, 255, 255, 0.7);font-size:20px">Dehradun Office</h6>
                                <p style="color:rgba(255, 255, 255, 0.7);text-transform:capitalize">199/178 Ravindra Nath Tagore Marg, Shakti Colony, near centri mall Dehradun- 248001 <br><span class="icon flaticon-call" style="color:#ffaa17"></span> <a href="tel:+919990175000" class="telephone">+91-999-017-5000</a></p>
                                <p style="color:#ffaa17"><span class="icon flaticon-email-2"></span> <a href="mailto:info@7cs.in" style="color:rgb(255 255 255 / 70%)">info@7cs.in</a></p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="auto-container">
                    <div class="inner clearfix">
                        <div class="copyright">&copy; Copyright 2025 and develop by <a href="https://digiwits.in/"style="color:#ffaa17">Digiwits.in</a></div>
                    </div>
                </div>
            </div>

        </footer>

    </div>
    <!--End pagewrapper-->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


    
    <!--<a href="https://wa.me/9990175000"><img src="WhatsApp.webp" id="whatsappicon" style="height: 65px;-->
    <!--width: 65px;-->
    <!--position: fixed;-->
    <!--bottom: 26px;-->
    <!--z-index: 9;-->
    <!--left: 24px;animation: rotateIcon 2s linear infinite;"></a>-->



    <script src="js/jquery.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/TweenMax.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/jquery.fancybox.js"></script>
    <script src="js/owl.js"></script>
    <script src="js/mixitup.js"></script>
    <script src="js/knob.js"></script>
    <script src="js/validate.js"></script>
    <script src="js/appear.js"></script>
    <script src="js/wow.js"></script>
    <script src="js/jQuery.style.switcher.min.js"></script>
    <script type="text/javascript" src="../../cdnjs.cloudflare.com/ajax/libs/js-cookie/2.1.2/js.cookie.min.js">
    </script>
    <script src="js/jarallax.min.js"></script>
    <script src="js/jquery.easing.min.js"></script>
    <script src="js/custom-script.js"></script>


    <script src="js/lang.js"></script>
    <script src="../../translate.google.com/translate_a/elementa0d8.js?cb=googleTranslateElementInit"></script>
    <script src="js/color-switcher.js"></script>
