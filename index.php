<?php
$title = "Home";
include 'include/header.php';
?>

<section class="home_banner">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-6">
                <div class="banner_cont">
                    <h6>welcome to our website</h6>
                    <h3>Designing websites that <span class="cl_greenish">tell your story</span> and <span class="cl_yellow">drive results</span></h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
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
                <div class="baner_form">
                    <form action="email.php" method="get">
                        <div class="form_title">
                            <h3> get in touch</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="banner_form_field">
                                    <input type="text" name="name" placeholder="Name">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="banner_form_field">
                                    <input type="email" name="email" placeholder="Email">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="banner_form_field">
                                    <input type="number" name="phone" placeholder="Number">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="banner_form_field">
                                    <input type="text" name="message" placeholder="Message">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="banner_form_btn">
                                    <button type="submit" class="themebtn"> submit now</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <span class="form_line"></span>
                </div>
            </div>
        </div>
    </div>
    <div class="banner_img_slider">
        <div class="banner_img_item img_item1">
            <img src='assets/images/banner_img1.webp' alt=''>
        </div>
        <div class="banner_img_item img_item2">
            <img src='assets/images/banner_img2.webp' alt=''>
        </div>
        <div class="banner_img_item img_item3">
            <img src='assets/images/banner_img3.webp' alt=''>
        </div>
        <div class="banner_img_item img_item4">
            <img src='assets/images/banner_img4.webp' alt=''>
        </div>
        <div class="banner_img_item img_item5">
            <img src='assets/images/banner_img5.webp' alt=''>
        </div>
        <div class="banner_img_item img_item1">
            <img src='assets/images/banner_img1.webp' alt=''>
        </div>
        <div class="banner_img_item img_item2">
            <img src='assets/images/banner_img2.webp' alt=''>
        </div>
        <div class="banner_img_item img_item3">
            <img src='assets/images/banner_img3.webp' alt=''>
        </div>
        <div class="banner_img_item img_item4">
            <img src='assets/images/banner_img4.webp' alt=''>
        </div>
        <div class="banner_img_item img_item5">
            <img src='assets/images/banner_img5.webp' alt=''>
        </div>
    </div>
    <div class="container">
        <div class="banner_tabs">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="banner_tab_title">
                        <div class="quote_icon">
                            <i class='bx bxs-quote-alt-left'></i>
                        </div>
                        <h3>Struggling to produce content due to limited resources?</h3>
                    </div>
                </div>
            </div>
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-ghost-writing-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-ghost-writing" type="button" role="tab" aria-controls="pills-ghost-writing"
                        aria-selected="true">ghost writing</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-book-editing-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-book-editing" type="button" role="tab" aria-controls="pills-book-editing"
                        aria-selected="false">book editing</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-proof-reading-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-proof-reading" type="button" role="tab" aria-controls="pills-proof-reading"
                        aria-selected="false">proof reading</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-book-publishing-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-book-publishing" type="button" role="tab" aria-controls="pills-book-publishing"
                        aria-selected="false">book publishing</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-book-marketing-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-book-marketing" type="button" role="tab" aria-controls="pills-book-marketing"
                        aria-selected="false">book marketing</button>
                </li>
            </ul>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-ghost-writing" role="tabpanel"
                    aria-labelledby="pills-ghost-writing-tab">
                    <div class="banner_para">
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. Lorem Ipsum is simply dummy text.</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-book-editing" role="tabpanel" aria-labelledby="pills-book-editing-tab">
                    <div class="banner_para">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-proof-reading" role="tabpanel" aria-labelledby="pills-proof-reading-tab">
                    <div class="banner_para">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quis, quam laboriosam. Vel, minus corrupti?</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-book-publishing" role="tabpanel" aria-labelledby="pills-book-publishing-tab">
                    <div class="banner_para">
                        <p> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Officia perferendis veritatis expedita blanditiis amet ad, non vitae praesentium quaerat qui nihil rerum perspiciatis aliquid dolorum voluptate asperiores laudantium distinctio! Excepturi vel quod, iure dolores reiciendis expedita, ab temporibus rem rerum dolorum perspiciatis ex?</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-book-marketing" role="tabpanel" aria-labelledby="pills-book-marketing-tab">
                    <div class="banner_para">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Hic suscipit vel ducimus ratione, unde eaque illo minima dolores similique aut necessitatibus ipsa.</p>
                    </div>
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