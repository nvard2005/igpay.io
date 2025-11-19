<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<section class="header">
    <div class="headerBorder"></div>
    <div class="wrapper">
        <div class="row v-center">
            <div class="header-item item-left">
                <div class="logo">
                    <a href="index.php"><img src="images/logo.png" style="width: 150px;" /> </a>
                </div>
            </div>
            <div class="header-item item-center">
                <div class="menu-overlay"></div>
                <nav class="menu">
                    <div class="mobile-menu-head">
                        <div class="go-back"><i class="fa fa-angle-left"></i></div>
                        <div class="current-menu-title"></div>
                        <div class="mobile-menu-close">&times;</div>
                    </div>
                    <ul class="menu-main">

                        <li class="<?php if ($current_page == "about-us.php") {
                                        echo "active";
                                    } ?>">
                            <a href="about-us.php"><?php echo $translations['About Us']?></a>
                        </li>

                        <li class="<?php if ($current_page == "services.php") {
                                        echo "active";
                                    } ?>">
                            <a href="services.php"><?php echo $translations['Services']?></a>
                        </li>

                        <li class="<?php if ($current_page == "features.php") {
                                        echo "active";
                                    } ?>">
                            <a href="features.php"><?php echo $translations['Features']?></a>
                        </li>

                        <li class="<?php if ($current_page == "industries.php") {
                                        echo "active";
                                    } ?>">
                            <a href="industries.php"><?php echo $translations['Industries']?></a>
                        </li>
                        <li>
                            <a href="https://blog.igpay.io/" target="_blank"><?php echo $translations['Blog']?></a>
                        </li>

                    </ul>
                </nav>
            </div>
            <div class="header-item item-right">

                <div class="selectWrapper">
                    <label for="language"></label>
                    <select name="language" id="language" class="select" style="font-size: 17px;background: #f7f7f7;color: #0faba0;border: none;top: 12px;position: relative;">
                        <option value="en">En</option>
                        <option value="ru">Ru</option>
                    </select>

                </div>
                <!-- <a href="#">EN <i class="fas fa-angle-down"></i></a> -->

                <a href="#getintouch" class="gsBtn"><?php echo $translations['Get In Touch']?></a>
                <div class="mobile-menu-trigger">
                    <span></span>
                </div>
            </div>
        </div>
    </div>
</section>