<style>
    .marginss
    {
        margin-bottom:15px;
    }
</style>
<!-- Modal Popup Form -->
<div id="mypopupform" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; display:flex; justify-content:center; align-items:center; display:none;">
    <div class="card p-4" style="position:relative; max-width:600px; width:100%; background:#fff; border-radius:10px;">
        <i class="fa fa-close" id="facloses" style="position:absolute; top:10px; right:10px; cursor:pointer;"></i>
        <h3 class="mb-3 text-center">Get in Touch</h3>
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

<!-- Script -->
<script>
    window.addEventListener("load", function() {
        if (!localStorage.getItem("popup_shown")) {
            setTimeout(function(){
                document.getElementById("mypopupform").style.display = "flex";
            }, 5000);
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        var facloses = document.getElementById("facloses");
        facloses.addEventListener("click", function() {
            document.getElementById("mypopupform").style.display = "none";
            localStorage.setItem("popup_shown", "yes");
        });
    });
</script>