<?php
$page_title = "Contact NeuraSafe | Book a Demo";
$page_description = "Connect with the NeuraSafe team to explore AI-powered safety and compliance tools that support reporting, audits, workflows, and operations across all industries.";
include 'includes/header.php'; ?>

<style>
    .recaptcha_btn {
        display: flex;
        justify-content: center;
        margin-top: 10px;
    }
</style>

<div class="inner_banner_section contact_us_banner"></div>
<div class="contact_page_section">
    <div class="contact_form_section" id="targetSection">
        <div class="container-1550">
            <div class="row align-items-center">
                <div class="col-12 col-md-6">
                    <div>
                        <h3 class="lets-build-title animate-fade-in ml-2">Reimagine HSE Operations</h3>
                        <p class="lets-build-paragraph animate-fade-in ml-2 mb-8">Have questions about our compliance management platform? Feel free to write to us!</p>
                    </div>
                    <div class="get_touch_section">
                        <div class="contact-container">
                            <div class="contact-box">
                                <h3 class="contact-title">Email Us</h3>

                                <p class="contact-info"><a href="https://mail.google.com/mail/?view=cm&to=support@neurasafe.io" target="_blank">support@neurasafe.io</a></p>
                            </div>

                            <div class="contact-box-2">
                                <h3 class="contact-title">Call Us</h3>
                                <p class="contact-info"><a href="tel:+971588110086">+971588110086</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="contact_form radial-card-wrapper">
                        <h4 class="tab_title">Contact Us</h4>
                        <form action="send-email.php" method="POST" onsubmit="return checkRecaptcha()">
                            <div class="input_field">
                                <input type="text" class="form-control" name="fullName" id="fullName" placeholder="Name" aria-label="Name" required>
                            </div>
                            <div class="input_field">
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email" aria-label="Email" required>
                            </div>
                            <div class="input_field">
                                <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone" aria-label="Phone" required>
                            </div>
                            <div class="input_field">
                                <input type="text" class="form-control" name="organization" id="organization" placeholder="Organization" aria-label="Organization" required>
                            </div>
                            <div class="input_field">
                                <select class="form-select" name="sector" id="sector" required>
                                    <option value="" disabled selected>Select Industry</option>
                                    <option value="Healthcare">Healthcare</option>
                                    <option value="Logistics & Transportation">Logistics & Transportation</option>
                                    <option value="Manufacturing">Manufacturing</option>
                                    <option value="Construction">Construction</option>
                                    <option value="Oil & Gas">Oil & Gas</option>
                                    <option value="Government & Public Sector">Government & Public Sector</option>
                                </select>
                            </div>
                            <div class="input_field">
                                <textarea class="form-control" name="message" id="message" placeholder="Message" required></textarea>
                            </div>
                            <div class="recaptcha_btn">
                                <div 
                                    class="g-recaptcha"
                                    data-sitekey="6LeNOEUsAAAAADuACpDcFLnRD9dW2NJPSZL3b_6Q"
                                    data-callback="enableSubmit"
                                    data-expired-callback="disableSubmit">
                                </div>
                            </div>
                            <!-- <div class="g-recaptcha" data-sitekey="6LeNOEUsAAAAADuACpDcFLnRD9dW2NJPSZL3b_6Q"></div> -->
                            <div class="consultaion_btn mt-5">
                                <button class="tp-btn-lg cus-primary-btn" type="submit" id="submitBtn">Get free consultation</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php include 'includes/footer.php'; ?>