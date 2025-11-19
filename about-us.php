<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IGPAY - About Us</title>
<link href="images/favicon.png" rel="icon" /> 
<link rel="stylesheet" type="text/css" href="scss/main.css">
<!-- <link rel="stylesheet" type="text/css" href="scss/main.scss"> -->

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
<div class="fullWidthContainer aboutUs">
    <?php include('includes/header.php'); ?>
    <section class="whatMotivates">
        <div class="wrapper">
            <div class="motivateHeader">
                <h2><?php echo $translations['About Us']?></h2>
                <p class="subTtl"><?php echo $translations['Igpay excels in resolving intricate issues. We view substantial challenges as chances to distinguish ourselves, enhancing our expertise to more effectively cater to the needs of our esteemed clients.']?></p>
            </div>
            <ul>
                <li class="trust">
                    <div class="contentHolder">
                        <p class="ttl"><?php echo $translations['Trust Worthy']?></p>
                        <p class="subTxt"><?php echo $translations['Establishing a reputable name and brand isnt a spontaneous occurrence; it results from years of consistently making the right decisions. What distinguishes us is our dedicated team and enduring connections with the most impactful figures in the payments industry.']?></p>
                    </div>
                </li>
                <li class="integrity">
                <div class="contentHolder">
                        <p class="ttl"><?php echo $translations['Integrity']?></p>
                        <p class="subTxt"><?php echo $translations['Our relentless pursuit of perfection and unwavering determination to enhance every facet of payment processing continually inspires and engages everyone involved, fostering a dedicated commitment to collaborating with or working for Igpay.']?></p>
                    </div>
                </li>
                <li class="innovations">
                <div class="contentHolder">
                        <p class="ttl"><?php echo $translations['Innovations']?></p>
                        <p class="subTxt"><?php echo $translations['Igpay is at the forefront of pioneering innovation. Whether its anticipating and preventing fraud and chargebacks, implementing effective risk management strategies, or navigating the realm of digital currencies, we consistently stay ahead in our thinking to ensure you stay ahead in your endeavors.']?></p>
                    </div>
                </li>
                <li class="specialities">
                <div class="contentHolder">
                        <p class="ttl"><?php echo $translations['Specialities']?></p>
                        <p class="subTxt"><?php echo $translations['Expertise lies in handling high-risk and global transactions, ensuring data security, proficiently managing risks, catering to national accounts, and providing payment solutions tailored for merchants with intricate service requirements.']?></p>
                    </div>
                </li>

            </ul>
        </div>
    </section>

    <section class="aboutUsSmartRouting">
        <div class="wrapper">
            <div class="smartRoutingSec">
                <div class="smartImgSec">
                    <img src="images/aboutus-smart-routing.png" alt="smart routing"/>
                </div>
                <div class="smartTxt">
                    <ul>
                        <li>
                            <div class="smartIconSec high"></div>
                            <div class="smarTtxtSec">
                                <p class="smartTtl"><?php echo $translations['Expandable. Customized. Integrated.']?></p>
                                <p class="smartSubTxt"><?php echo $translations['We offer seamless integration options through both redirect and direct API integration. Our system boasts a distinctive feature: the ability to seamlessly transfer data to other transaction-involved systems.']?></p>
                            </div>
                        </li>
                        <li>
                            <div class="smartIconSec superFast"></div>
                            <div class="smarTtxtSec">
                                <p class="smartTtl"><?php echo $translations['Expandable Defense']?></p>
                                <p class="smartSubTxt"><?php echo $translations['gateways offer top-tier security for enterprises. Our commitment to the utmost defense is unwavering as we persistently pursue and consistently integrate improvements.']?></p>
                            </div>
                        </li>
                        <li>
                            <div class="smartIconSec tech"></div>
                            <div class="smarTtxtSec">
                                <p class="smartTtl"><?php echo $translations['Igpay Security']?></p>
                                <p class="smartSubTxt"><?php echo $translations['Global businesses face an escalating challenge with cyber crimes, posing a threat to enterprises of all scales. Safeguard your data and streamline your compliance scope through the advanced services of Igpay gateway.']?></p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="howItWorks">
        <div class="wrapper">
            <div class="howHeader">
                <p class="smTtle"><?php echo $translations['How it works?']?></p>
                <h2><?php echo $translations['Instant Deployment']?></h2>
            </div>
            <div class="howContent">
                <ul>
                    <li>
                        <p class="stepTtl one"><?php echo $translations['Select Service']?></p>
                        <p class="stepTxt"><?php echo $translations['Streamlining PCI compliance and audit procedures can result in substantial six-figure cost savings. Revolutionize Your Returns with Igpay Gateway Services TRY IGPAY NOW!']?></p>
                    </li>
                    <li>
                        <p class="stepTtl two"><?php echo $translations['Deploy in Minutes']?></p>
                        <p class="stepTxt"><?php echo $translations['Employing various firewall measures and advanced cloud encryption empowers you to handle credit card and transactional data securely, storing it beyond your system.']?></p>
                    </li>
                    <li>
                        <p class="stepTtl three"><?php echo $translations['Modify Plan to your needs']?></p>
                        <p class="stepTxt"><?php echo $translations['Gain the ability to securely oversee and analyze customer payment information in real time, from any location, at any time.']?></p>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- <section class="license-section">
    <div class="license-container">
        <div class="license-info">
        <h2><?php echo $translations['Regulatory Compliance']?></h2>
            <img src="images/msb-logo.png" onclick="openLicense()">
            <p>
            <?php echo $translations['msb_description']; ?>
            </p>
        </div>
    </div>
</section> -->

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