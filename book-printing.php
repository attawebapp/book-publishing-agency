<?php
$desc = "Maskin Services offers top of the line book printing services that make your vision come to life in high quality. ";
$title  = "Maskin Book Printing Services | Maskin Services";
include 'include/header.php';
?>

<section class="inner_banner">

     <!-- <div class="inner_banner_img">
        <img src="assets/images/banner.webp" alt="images">
    </div> -->
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="inner_cont">
                    <h3>Cost-Effective Book Printing for Self-Published Authors</h3>
                    <p><?php echo $brand_name?> has been providing reliable and affordable book printing services for more than ten years, utilizing state-of-the-art digital printing technology. Our advanced printing systems deliver exceptional clarity and consistency for both monochrome and full-color publications. We use CMYK toner technology to ensure crisp results across a range of paper stocks, whether coated or uncoated.</p>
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
                <?php include('sections/form.php') ?>
            </div>
        </div>
    </div>

</section>


<section class="sub_inner_banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="sub_inner_cont">
                    <h3>Premium Printing Facility Based in the United States</h3>
                    <p><?php echo $brand_name?> guarantees long-lasting quality and professional craftsmanship with every book we produce.</p>
                    <h4>Our Printing Capabilities Include</h4>
                    <ul>
                        <li>Superior print quality with standard and premium options in both black-and-white and color</li>
                        <li>Standard paper choices including cream uncoated, white uncoated, and white coated</li>
                        <li>Extensive trim size options such as US Trade, US Letter, Digest, Executive, A5, A4, pocket sizes, landscape formats, calendars, comic books, children’s books, and more</li>
                        <li>Cover options including paperback, softcover, and hardcover</li>
                        <li>Multiple binding methods including perfect binding, coil binding, saddle stitching, hardcover case wrap, and linen hardcover with dust jackets</li>
                    </ul>
                    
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
                    <img src="assets/images/services_images/book-printing-1.webp" alt="images">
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