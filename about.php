<?php
$desc = "Publishing your book Services being a reliable book publishing firm, is specialized in converting ideas into the elegant books which stimulate the readers.";
$title = 'About Us | Publishing your book Services';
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
                    <h3>Our Story</h3>
                </div>
            </div>
        </div>
    </div>
    
</section>
 
 
<section class="sub_inner_banner white-bg">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="sub_inner_cont">
                    <h3>About <?php echo $brand_name;?></h3>
                    <p><?php echo $brand_name;?> is dedicated to helping authors bring their stories to life through professional writing, editing, publishing, and marketing services. Our mission is to support writers at every stage of their journey, providing the tools and expertise needed to turn ideas into beautifully published books and build a strong presence in the literary world.</p>
                    <p>With a passionate team of publishing experts, <?php echo $brand_name;?> focuses on delivering high quality solutions tailored to each author’s vision. From manuscript development to global distribution, we ensure that every book is professionally crafted and ready to make a lasting impact.</p>
                     
                    <div class="banner_btn">
                        <div class="s_btn">
                            <a href="javascript:;" onclick="openPopup()" class="themebtn">Get Started Now</a>
                        </div>
                        <div class="s_btn">
                            <a href="javascript:;" onclick="openPopup()" class="themebtn btn-greenish">Explore Our Pricing</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="sub_inner_img">
                    <img src="assets/images/services_images/about_img.webp" alt="images">
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'sections/innovative.php'; ?> 
<?php include 'sections/our_books.php'; ?>
<?php include 'sections/our_pricing.php'; ?>
<?php include 'sections/team_work.php'; ?>
<?php include 'sections/portfolio.php'; ?>
<?php include 'sections/projects.php'; ?>
<?php include 'sections/author_speak.php'; ?>
<?php include 'sections/faq_sect.php'; ?>






<?php include 'include/footer.php'; ?>