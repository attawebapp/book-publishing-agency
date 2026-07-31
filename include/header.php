<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <?php include 'include/css.php'; ?>
    <title><?php echo isset($title) ? $title : 'Home';  ?></title>
</head>

<?php
$brand_name = "The Creative Agency";
$email = "VX8yR@example.com";
$phone = "123-456-7890";
$address = "123 Main St, Anytown USA";

?>

<body>
    <header class="header">
        <div class="header_top">
            <div class="container">
                <div class="top_bar">
                    <p>Designing websites that inspire, engage & convert</p>
                    <div class="top_info">
                        <a href="tel:<?php echo $phone; ?>"> <?php echo $phone; ?></a>
                        <a href="mailto:<?php echo $email; ?>"> <?php echo $email; ?></a>
                        <a href="javascript:;">live chat</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="header-main">
                <a href="index.php" class="header__logo">
                    <img src="assets/images/logo.webp" alt="Logo" class="imgFluid" />
                </a>
                <ul class="header-main__nav">
                    <li><a href="index.php"
                            class="<?php echo (strpos($_SERVER['PHP_SELF'], "index.php") !== false ? "active" : ""); ?>">home</a>
                    </li>
                    <li><a href="about.php"
                            class="<?php echo (strpos($_SERVER['PHP_SELF'], "about.php") !== false ? "active" : ""); ?>">about</a>
                    </li>
                    <li class="dropdown"><a href="javascript:;">our services <i class="bx bx-chevron-down"></i></a>
                        <ul class="dropdown_menu">
                            <li class="dropdown-submenu"><a class="dropdown-item" href="ghostwriting.php">Ghostwriting <span class="dropdown-toggle"></span></a>
                                <ul class="dropdown_menu">
                                    <li><a class="dropdown-item" href="fiction.php">Fiction Writing <span class="dropdown-toggle"></span></a>
                                        <ul class="dropdown_menu">
                                            <li><a class="dropdown-item" href="horror-writting.php">Horror Writing</a></li>
                                            <li><a class="dropdown-item" href="mystery-writting.php">Mystery Writing</a></li>
                                            <li><a class="dropdown-item" href="historical-writting.php">Historical Writing</a></li>
                                            <li><a class="dropdown-item" href="fantasy-writting.php">Fantasy Writing</a></li>
                                            <li><a class="dropdown-item" href="sc-fi-writting.php">Sc-Fi Writing</a></li>
                                        </ul>
                                    </li>
                                    <li><a class="dropdown-item" href="non-fiction.php">Non-Fiction Writing <span class="dropdown-toggle"></span></a>
                                        <ul class="dropdown_menu">
                                            <li><a class="dropdown-item" href="memoir-writing.php">Memoir Writing</a></li>
                                            <li><a class="dropdown-item" href="childern-books.php">Children Book Writing</a></li>
                                            <li><a class="dropdown-item" href="autobiography.php">Autobiography Writing</a></li>
                                            <li><a class="dropdown-item" href="script.php">Script Writing</a></li>
                                            <li><a class="dropdown-item" href="song.php">Song Writing</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li class="dropdown-submenu"><a class="dropdown-item" href="proofreading-and-editing.php">Proofreading And Editing <span class="dropdown-toggle"></span></a>
                                <ul class="dropdown_menu">
                                    <li><a class="dropdown-item" href="childern-book-editing.php">Children's Book Editing</a></li>
                                    <li><a class="dropdown-item" href="proofreading-and-editing.php">Proofreading And Editing</a></li>
                                    <li><a class="dropdown-item" href="book-formating.php">Book Formatting</a></li>
                                </ul>
                            </li>
                            <li class="dropdown-submenu"><a class="dropdown-item" href="book-publishing.php">Book Publishing</a></li>
                            <li class="dropdown-submenu"><a class="dropdown-item" href="book-marketing.php">Book Marketing</a></li>
                            <li class="dropdown-submenu"><a class="dropdown-item" href="book-cover-design.php">Book Cover Design</a></li>
                            <li class="dropdown-submenu"><a class="dropdown-item" href="audiobook-publishing.php">Audiobook Narration</a></li>
                            <li class="dropdown-submenu"><a class="dropdown-item" href="book-printing.php">Book Printing</a></li>
                            <li class="dropdown-submenu"><a class="dropdown-item" href="seo-content-writing.php">SEO Content Writing</a></li>
                            <li class="dropdown-submenu"><a class="dropdown-item" href="author-website-design.php">Author Website Design</a></li>
                        </ul>
                    </li>
                    <li><a href="book-publishing.php"
                            class="<?php echo (strpos($_SERVER['PHP_SELF'], "book-publishing.php") !== false ? "active" : ""); ?>">Book Publishing</a></li>
                    <li><a href="book-marketing.php"
                            class="<?php echo (strpos($_SERVER['PHP_SELF'], "book-marketing.php") !== false ? "active" : ""); ?>">Book marketing</a></li> 
                    <li><a href="contact.php"
                            class="<?php echo (strpos($_SERVER['PHP_SELF'], "contact.php") !== false ? "active" : ""); ?>">contact us</a></li>
                </ul>
                <div class="s_btn">
                    <a href="javascript:;" onclick="openPopup()" class="themebtn">Get Started Now</a>
                </div>
            </div>
        </div>
    </header>
    <sidebar class="responsive_menu">
        <div class="menu_logo" id="menu_logo">
            <a href="index" class="responsive_logo"><img src="assets/images/logo.webp" alt="images"></a>
            <a href="javascript:;" class="open_menu"><i class='bx bx-menu-alt-right'></i></a>
        </div>

        <div class="side_menu">
            <a href="javascript:;" class="close_menu"><i class='bx bx-x'></i></a>
            <form action="" class="side_form">
                <button type="submit"><i class='bx bx-search'></i></button>
                <input type="text" placeholder="Search Servies..">
            </form>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">about us</a></li>

                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading1">
                            <li class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapse1" aria-expanded="false"
                                aria-controls="flush-collapse1">
                                <a href="javascript:;">Fiction Writing</a></a>
                            </li>
                        </h2>
                        <div id="flush-collapse1" class="accordion-collapse collapse"
                            aria-labelledby="flush-heading1" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="link_row">
                                    <div class="link_colom">
                                        <li><a href="fiction.php">Fiction Writing</a></li>
                                        <li><a href="horror-writting.php">Horror Writing</a></li>
                                        <li><a href="mystery-writting.php">Mystery Writing</a></li>
                                        <li><a href="historical-writting.php">Historical Writing</a></li>
                                        <li><a href="fantasy-writting.php">Fantasy Writing</a></li>
                                        <li><a href="sc-fi-writting.php">Sc-Fi Writing</a></li>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading2">
                            <li class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapse2" aria-expanded="false"
                                aria-controls="flush-collapse2">
                                <a href="javascript:;">Non-Fiction Writing</a></a>
                            </li>
                        </h2>
                        <div id="flush-collapse2" class="accordion-collapse collapse"
                            aria-labelledby="flush-heading2" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="link_row">
                                    <div class="link_colom">
                                        <li><a href="non-fiction.php">Non-Fiction Writing</a></li>
                                        <li><a href="memoir-writing.php">Memoir Writing</a></li>
                                        <li><a href="childern-books.php">Children Book Writing</a></li>
                                        <li><a href="autobiography.php">Autobiography Writing</a></li>
                                        <li><a href="script.php">Script Writing</a></li>
                                        <li><a href="song.php">Song Writing</a></li>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading3">
                            <li class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapse3" aria-expanded="false"
                                aria-controls="flush-collapse3">
                                <a href="javascript:;">Proofreading And Editing</a>
                            </li>
                        </h2>
                        <div id="flush-collapse3" class="accordion-collapse collapse"
                            aria-labelledby="flush-heading3" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="link_row">
                                    <div class="link_colom">
                                        <li><a href="proofreading-and-editing.php">Proofreading And Editing</a></li>
                                        <li><a href="childern-book-editing.php">Children's Book Editing</a></li>
                                        <li><a href="proofreading-and-editing.php">Proofreading And Editing</a></li>
                                        <li><a href="book-formating.php">Book Formatting</a></li>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <li><a href="book-publishing.php">Book Publishing</a></li>
                <li><a href="ghostwriting.php">Ghostwriting</a></li>
                <li><a href="book-cover-design.php">Book Cover Design</a></li>
                <li><a href="audiobook-publishing.php">Audiobook Narration</a></li>
                <li><a href="book-printing.php">Book Printing</a></li>
                <li><a href="seo-content-writing.php">SEO Content Writing</a></li>
                <li><a href="book-marketing.php">Book Marketing</a></li>
                <li><a href="author-website-design.php">Author Website Design</a></li>
                <li><a href="contact.php">contact Us</a></li>
            </ul>
        </div>
        <div class="responsive_overly">
        </div>

    </sidebar>