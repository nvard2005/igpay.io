<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IGPAY - Features</title>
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
    <div class="featuresPage">
        <section class="featuresBanner innerBannerBg">
            <div class="wrapper">
                <div class="txtSec">
                    <p class="ttlOne"><?php echo $translations['IGPay Gateway']?></p>
                    <div class="ttlTwo">
                        <p><span><?php echo $translations['Integrated.']?></span> <span><?php echo $translations['Secure.']?></span> <span><?php echo $translations['Seamless.']?></span> <span><?php echo $translations['Fast.']?></span></p>
                    </div>
                    <div class="paraTxt">
                        <p><?php echo $translations['In the constantly changing realm of business, its crucial for merchants to demonstrate flexibility, smoothly incorporating innovative payment solutions while reducing interruptions and financial investments. With a wealth of experience creating versatile payment systems for enterprises of all sizes, Igpay distinguishes itself as an expert skilled in utilizing both current and state-of-the-art technologies. This proficiency allows for the seamless facilitation of payments across a variety of channels.']?></p>
                    </div>
                </div>
                <h1 class="pageBannerTtl"><?php echo $translations['Features']?></h1>
            </div>
        </section><br>
        <section class="featuresSec">
            <div class="wrapper">
                <div class="circleTxt">
                    <div class="numberTxt one">
                        <div class="numberTtlRow">
                            <span class="number">01</span>
                            <span class="ttl"><?php echo $translations['Fraud & Chargeback']?></span>
                            <span class="border"></span>
                        </div>
                        <div class="txtRow">
                            <span><?php echo $translations['Through a unified platform, we grant entry to our extensive network of prominent banks that issue cards, alongside our acclaimed program designed for managing chargebacks and combating fraud.']?></span>
                        </div>
                    </div>
                    <div class="numberTxt two">
                        <div class="numberTtlRow">
                            <span class="number">02</span>
                            <span class="ttl"><?php echo $translations['data vault']?></span>
                            <span class="border"></span>
                        </div>
                        <div class="txtRow">
                            <span><?php echo $translations['Our secure Data Vault preserves customer payment details for upcoming transactions, subscriptions, and installment plans. This enables the creation of comprehensive customer profiles and facilitates the issuance of VIP invitations by leveraging diverse historical data.']?></span>
                        </div>
                    </div>
                    <div class="circles">
                        <div class="circleOne">
                            <div class="processIcons">
                                <span class="atmCard"></span>
                                <span class="check"></span>
                                <span class="bank"></span>
                                <span class="person"></span>
                            </div>
                        </div>
                        <div class="circleTwo"></div>
                        <div class="circleThree rippleCircle">
                            <div class="logoIcon"></div>
                        </div>
                        <div class="view">
                            <div class="plane main">
                            <div class="circle"></div>
                            <div class="circle"></div>
                            <div class="circle"></div>
                            <div class="circle"></div>
                            <div class="circle"></div>
                            <div class="circle"></div>
                            </div>
                        </div>
                    
                    </div>
                    <div class="numberTxt three">
                        <div class="numberTtlRow">
                            <span class="number">03</span>
                            <span class="ttl"><?php echo $translations['Interchange Optimizer']?></span>
                            <span class="border"></span>
                        </div>
                        <div class="txtRow">
                            <span><?php echo $translations['Merchants may face elevated transaction fees when their payment processor lacks the necessary proficiency and technical knowledge to effectively manage each transaction, leading to a higher likelihood of transaction downgrades.']?></span>
                        </div>
                    </div>
                    <div class="numberTxt four">
                        <div class="numberTtlRow">
                            <span class="number">04</span>
                            <span class="ttl"><?php echo $translations['Trusted & Vetted Security']?></span>
                            <span class="border"></span>
                        </div>
                        <div class="txtRow">
                            <span><?php echo $translations['As the frequency and severity of cybercrime are on the rise, Igpay takes additional measures beyond adhering to PCI compliance. We implement end-to-end encryption and employ sophisticated fraud protection measures customized to the specific needs of your business.']?></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="specialFeatures">
            <div class="wrapper">
                <div class="secBg">
                    <div class="ttlTxt">
                        <span class="igPayTxt"><?php echo $translations['IGPay']?></span>
                        <span class="featuresTxt"><?php echo $translations['Features']?></span>
                    </div>
                    <div class="blueSec">
                        <div class="blueRows">
                            <p class="ttl one"><?php echo $translations['Optimize Allocation of IT and Accounting Assets']?></p>
                            <p class="subTxt"><?php echo $translations['Streamlining PCI compliance and audit procedures can result in substantial six-figure cost savings.']?></p>
                        </div>
                        <div class="blueRows">
                            <p class="ttl two"><?php echo $translations['Minimize Liability and Exposure']?></p>
                            <p class="subTxt"><?php echo $translations['Employing diverse firewall mechanisms and advanced cloud encryption enables secure processing and storage of credit card and transactional data external to your system.']?></p>
                        </div>
                        <div class="blueRows">
                            <p class="ttl three"><?php echo $translations['Enhance IT Responsiveness']?></p>
                            <p class="subTxt"><?php echo $translations['Gain real-time access for secure management and analysis of customer payment information from any location, at any time.']?></p>
                        </div>
                    </div>
                    <div class="mainTxt">
                        <p class="oneTxt"><?php echo $translations['we believe in the power of collaboration to unlock new possibilities for success.']?></p>
                        <p class="twoTxt"><?php echo $translations['Empowering Success through Collaborative Excellence.']?></p>
                        <p class="threeTxt"><?php echo $translations['Global businesses face an escalating challenge with cyber crimes, posing a threat to enterprises of all scales. Safeguard your data and streamline your compliance scope through the advanced services of Igpay gateway.']?></p>
                        <p class="fourTxt"><?php echo $translations['Revolutionize Your Returns with Igpay Gateway Services']?></p>
                    </div>
                    <a href="#getintouch" class="greenBtn"><?php echo $translations['Get Started']?></a>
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