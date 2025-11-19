<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IGPAY - Services</title>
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
    <div class="servicesPage">
        <section class="servicesBanner innerBannerBg">
            <div class="wrapper">
                <div class="txtSec">
                    <p class="ttlOne"><?php echo $translations['IGPay Gateway']?></p>
                    <div class="ttlTwo">
                        <p><?php echo $translations['Empower Transactions<br>with Full-Service Processor.']?></p>
                    </div>
                    <div class="paraTxt">
                        <p><?php echo $translations['In todays dynamic landscape, merchants must adapt swiftly, implementing new payment solutions with minimal disruption and capital expense. With years of expertise in crafting adaptable payment solutions for merchants of all sizes, ay is exceptionally positioned to harness both current and emerging technologies, enabling seamless payment facilitation across channels.']?></p>
                    </div>
                </div>
                <h1 class="pageBannerTtl"><?php echo $translations['Services']?></h1>
            </div>
        </section>
        <section class="empowers">
            <div class="wrapper">
                <h2><?php echo $translations['Empower Transactions']?></h2>
                <div class="empowersTxt">
                    <ul>
                        <li>
                            <div class="iconTxtSec">
                                <div class="icon">
                                    <span class="risk"></span>
                                </div>
                                <div class="txt">
                                    <p class="ttl"><?php echo $translations['Merchants with Minimal Risk']?></p>
                                    <p class="subTxt"><?php echo $translations['Empower your low-risk business with our robust gateway, allowing seamless processing at the most competitive rates and interchange points. Explore our website to uncover the reasons why Igpay Solutions stands out as the top choice for merchant services catering to businesses with minimal risk.']?></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="iconTxtSec">
                                <div class="icon">
                                    <span class="ecom"></span>
                                </div>
                                <div class="txt">
                                    <p class="ttl"><?php echo $translations['Merchants at High Risk']?></p>
                                    <p class="subTxt"><?php echo $translations['For enterprises categorized as high-risk, we recognize the intricacies of your payment requirements in a landscape of constant rule and regulation shifts. As a payment provider specializing in risk management, we provide in-house underwriting services.']?></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="iconTxtSec">
                                <div class="icon">
                                    <span class="chargeBack"></span>
                                </div>
                                <div class="txt">
                                    <p class="ttl"><?php echo $translations['Ecommerce Merchants']?></p>
                                    <p class="subTxt"><?php echo $translations['Elevating e-commerce is at the core of what we do at Igpay. Our expertise lies in empowering online merchants to boost sales and enhance conversions. Weve curated solutions that streamline payment processes and provide valuable insights into customer behavior.']?></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="iconTxtSec">
                                <div class="icon">
                                    <span class="highRisk"></span>
                                </div>
                                <div class="txt">
                                    <p class="ttl"><?php echo $translations['Pro Services by IGPAY']?></p>
                                    <p class="subTxt"><?php echo $translations['Elevate your team with IGPAY Pro Services. Gain immediate access to seasoned payment experts equipped with the knowledge required to devise optimal solutions at the most competitive rates.']?></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="iconTxtSec">
                                <div class="icon">
                                    <span class="pro"></span>
                                </div>
                                <div class="txt">
                                    <p class="ttl"><?php echo $translations['IGPAY Chargeback Guard']?></p>
                                    <p class="subTxt"><?php echo $translations['Igpay Chargeback Guard is a crucial solution for safeguarding your merchant account from the threats of chargebacks and fraud. Preserving the health of your account and preventing potential freezes or terminations is our primary goal.']?></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="iconTxtSec">
                                <div class="icon">
                                    <span class="pro"></span>
                                </div>
                                <div class="txt">
                                    <p class="ttl"><?php echo $translations['Tranzlytics']?></p>
                                    <p class="subTxt"><?php echo $translations['Tranzlytics is your partner in minimizing chargebacks and preventing fraud. By employing alerts, predictive analytics, and representments, we significantly decrease the risk associated with these challenges.']?></p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="presentServices">
            <div class="wrapper">
                <div class="bgColor">
                    <h2><?php echo $translations['List of Industries']?></h2>
                    <p><?php echo $translations['Igpay Chargeback Guard is a crucial solution for safeguarding your merchant account from the threats of chargebacks and fraud. Preserving the health of your account and preventing potential freezes or terminations is our primary goal. Through a unified interface, we grant you seamless access to our extensive network of leading card issuing banks worldwide.']?></p>
                    <div class="industries">
                        <ul>
                            <li><?php echo $translations['Merchant']?><br><?php echo $translations['Services']?></li>
                            <li><?php echo $translations['Igpay']?><br><?php echo $translations['Cash Discount']?></li>
                            <li><?php echo $translations['Retail']?><br><?php echo $translations['Businesses']?></li>
                            <li><?php echo $translations['Mobile']?><br><?php echo $translations['Payments']?></li>
                            <li><?php echo $translations['Digital']?><br><?php echo $translations['Goods Services']?></li>
                            <li><?php echo $translations['High-Risk']?><br><?php echo $translations['Merchants']?></li>
                        </ul>
                    </div>
                </div>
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