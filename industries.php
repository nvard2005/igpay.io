<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IGPAY - Industries</title>
<link href="images/favicon.png" rel="icon" />
<link rel="stylesheet" type="text/css" href="scss/main.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"/>
</head>
<body>
<?php
// Default language is English
$language = isset($_GET['language']) ? $_GET['language'] : 'en';

// Include language file based on selected language
if ($language === 'ru') {
    include('ru.php');
} else {
    include('en.php');
}
?> 
<div class="fullWidthContainer">
    <?php include('includes/header.php'); ?>
    <div class="industriesPage">
        <section class="industriesBanner innerBannerBg">
            <div class="wrapper">
            <div class="txtSec">
                    <p class="ttlOne"><?php echo $translations['IGPay Gateway']?></p>
                    <div class="ttlTwo">
                        <p><?php echo $translations['Seamless facilitation of payments Across a variety of channels']?></p>
                    </div>
                    <div class="paraTxt">
                        <p><?php echo $translations['In the constantly changing realm of business, its crucial for merchants to demonstrate flexibility, smoothly incorporating innovative payment solutions while reducing interruptions and financial investments. With a wealth of experience creating versatile payment systems for enterprises of all sizes, Igpay distinguishes itself as an expert skilled in utilizing both current and state-of-the-art technologies. This proficiency allows for the seamless facilitation of payments across a variety of channels.']?></p>
                    </div>
                </div>
                <h1 class="pageBannerTtl"><?php echo $translations['Industries']?></h1>
            </div>
        </section>
        <section class="merchantList">
            <div class="wrapper">
                <h2><?php echo $translations['Our Merchants list']?></h2>
                <ul class="industriesTable">
                    <li><?php echo $translations['Air']?> &amp; <?php echo $translations['Water Filtration']?></li>
                    <li><?php echo $translations['Electronic Business']?></li>
                    <li><?php echo $translations['Nutraceutical']?></li>
                    <li><?php echo $translations['Antiques / Collectibles']?></li>
                    <li><?php echo $translations['Extended Warranty']?></li>
                    <li><?php echo $translations['Online Gaming']?></li>
                    <li><?php echo $translations['Auto Parts']?> &amp; <?php echo $translations['Accessories']?></li>
                    <li><?php echo $translations['Financial Aid Consulting']?></li>
                    <li><?php echo $translations['Online Psychics']?></li>
                    <li><?php echo $translations['Auto Transportation']?></li>
                    <li><?php echo $translations['Fine']?> &amp; <?php echo $translations['Fashion Jewellery']?></li>
                    <li><?php echo $translations['Pawn Shops']?> &amp;<?php echo $translations['Pawn brokers']?></li>
                    <li><?php echo $translations['Beer Sales']?> &amp; <?php echo $translations['Clubs']?></li>
                    <li><?php echo $translations['Functional foods']?></li>
                    <li><?php echo $translations['Pet Shops']?> &amp; <?php echo $translations['Supply Stores']?></li>
                    <li><?php echo $translations['Business to Business']?></li>
                    <li><?php echo $translations['Herbal Supplements']?></li>
                    <li><?php echo $translations['precious metals and coins']?></li>
                    <li><?php echo $translations['Coaching']?> &amp;<?php echo $translations['Biz Opp']?></li>
                    <li><?php echo $translations['Insurance Brokerage']?></li>
                    <li><?php echo $translations['SEO / SEM']?></li>
                    <li><?php echo $translations['Credit']?> &amp; <?php echo $translations['Collections']?></li>
                    <li><?php echo $translations['Liquor Sales']?></li>
                    <li><?php echo $translations['Storage Facility']?></li>
                    <li><?php echo $translations['Debt Consolidation']?></li>
                    <li><?php echo $translations['Magazine Sales']?></li>
                    <li><?php echo $translations['Subscription Billing']?></li>
                    <li><?php echo $translations['Digital Goods']?></li>
                    <li><?php echo $translations['Match Making Services']?></li>
                    <li><?php echo $translations['Trial Offers']?></li>
                    <li><?php echo $translations['Discount Buying Clubs']?></li>
                    <li><?php echo $translations['Mobile App Software']?></li>
                    <li><?php echo $translations['Travel']?></li>
                    <li><?php echo $translations['Direct Marketing']?></li>
                    <li><?php echo $translations['Mobile Payments']?></li>
                    <li><?php echo $translations['Vaping / E-cig']?></li>
                    <li><?php echo $translations['Downloadable Software']?></li>
                    <li><?php echo $translations['Multi Level Marketing']?></li>
                    <li><?php echo $translations['Web Design / Development']?></li>
                    <li><?php echo $translations['Educational Software']?></li>
                    <li><?php echo $translations['Nootropics']?></li>
                    <li><?php echo $translations['Wine Sales']?> &amp; <?php echo $translations['Clubs']?></li>
                </ul>
            </div>
        </section>
    </div>
    <?php include('includes/getintouch.php'); ?>
    <?php include('includes/footer.php'); ?>
</div>
<?php include('includes/jscode.php'); ?>

<!-- language code -->
<script>
    // Add event listener to the dropdown menu
    document.getElementById('language').addEventListener('change', function () {
      var selectedLanguage = this.value;
      // Redirect to the same page with the selected language parameter
      window.location.href = window.location.pathname + '?language=' + selectedLanguage;
    });

    // Check if there's a language parameter in the URL
    var urlParams = new URLSearchParams(window.location.search);
    var languageParam = urlParams.get('language');
    // If there's a language parameter, set the dropdown menu to the corresponding value
    if (languageParam) {
      document.getElementById('language').value = languageParam;
    } else {
      // Otherwise, set the dropdown menu to the default language (English)
      document.getElementById('language').value = 'en';
    }
  </script>
</body>
</html>