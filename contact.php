<?php
$desc = "Looking for someone reliable to get your book published or completed? Publishing your book Services is all set to provide you with their comprehensive services. Contact us now!";
$title = 'Contact Us | Publishing your book Services';
include 'include/header.php';
?>
<section class="inner_banner">
    <!-- <div class="inner_banner_img">
        <img src="assets/images/banner.webp" alt="images">
    </div> -->
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-6">
                <div class="inner_cont text-center">
                    <h3>Contact Us</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact_section">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <div class="contact_title">
                    <h3>Contact us</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="contact_title">
                    <p>If you have any questions, feel free to contact us via phone, email, or form.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="cotact_form_main">
                    <h3 class="contact_form_title">get in touch</h3>
                    <form action="email.php">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="contact_form_item">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" placeholder="Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contact_form_item">
                                    <label for="phone">Phone Number</label>
                                    <input type="number" name="phone" id="phone" placeholder="Phone">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="contact_form_item">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" placeholder="Email">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="contact_form_item">
                                    <label for="message">your Message</label>
                                    <textarea name="message" id="message" placeholder="Message"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contact_form_btn">
                                    <button type="submit" class="themebtn">Send Message</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="contact_info">
                    <h3 class="contact_form_title">get in touch</h3>
                    <div class="info_main">
                        <a href="tel:<?php echo $phone; ?>" class="contact_info_item">
                            <div class="contact_info_icon">
                                <i class='bx bxs-phone'></i>
                            </div>
                            <div class="contact_info_text">
                                <span>Phone</span>
                                <p><?php echo $phone; ?></p>
                            </div>
                        </a>
                        <a href="mailto:<?php echo $email; ?>" class="contact_info_item">
                            <div class="contact_info_icon">
                                <i class='bx bx-envelope'></i>
                            </div>
                            <div class="contact_info_text">
                                <span>Email</span>
                                <p><?php echo $email; ?></p>
                            </div>
                        </a>
                        <a href="tel:<?php echo $address; ?>" class="contact_info_item">
                            <div class="contact_info_icon">
                                <i class='bx bxs-map'></i>
                            </div>
                            <div class="contact_info_text">
                                <span>Address</span>
                                <p><?php echo $address; ?></p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="business_hours">
                    <h3 class="contact_form_title">Business Hours</h3>
                    <div class="open_days">
                        <div>
                            <span>Monday - Friday</span>
                            <p>9:00PM - 6:00AM</p>
                        </div>
                        <div>
                            <span>Saturday</span>
                            <p>9:00PM - 6:00AM</p>
                        </div>
                        <div>
                            <span>Sunday</span>
                            <p>9:00AM - 6:00AM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="contact_map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d52859625.873751506!2d-161.6458215068694!3d36.037492887324426!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54eab584e432360b%3A0x1c3bb99243deb742!2sUnited%20States!5e0!3m2!1sen!2s!4v1773880844712!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>

<?php include 'include/footer.php'; ?>