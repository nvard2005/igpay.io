<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IGPAY - High Risk Payment Gateway for Gaming in India</title>
<link rel="stylesheet" type="text/css" href="scss/main.scss">
<link rel="stylesheet" type="text/css" href="scss/pages/home.scss">
<link href="images/favicon.png" rel="icon" />
<?php include('includes/head.php'); ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

  <!-- <script src="https://www.google.com/recaptcha/enterprise.js?render=6LdMEREqAAAAACUI7cKHSxZmU9VgA0xiGNwrCci0"></script> -->
  <!-- Your code -->

</head>
<body>
    

<!-- <script>
  function onClick(e) {
    e.preventDefault();
    grecaptcha.enterprise.ready(async () => {
      const token = await grecaptcha.enterprise.execute('6LdMEREqAAAAACUI7cKHSxZmU9VgA0xiGNwrCci0', {action: 'LOGIN'});
    });
  }
</script> -->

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
<div class="fullWidthContainer home">
    <?php include('includes/header.php'); ?>
    <section class="paymentProcessor">
        <p class="subTtl"> <?php echo $translations['World Leading'];?></p>
        <p class="mainTtl"> <?php echo $translations['Payment Processor'];?></p>
        <div class="wrapper">
            <div class="animSec">
                <div class="mobile">
                    <img src="images/mobile.png" alt="">
                    <div class="fingerPrint">
                        <svg id="fingerprint" fingerprint width="60px" height="60px" viewBox="0 0 34 34" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <g id="document" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <g id="_fingerprint" transform="translate(1.000000, 1.000000)" stroke="#000000">
                                    <circle id="outer-circle" cx="16" cy="16" r="16" class="abc"></circle>
                                    <g transform="translate(7.000000, 6.000000)" stroke-linecap="round">
                                        <path id="a" d="M3.14414922,1.97419264 C3.14414922,1.97419264 5.30885997,0.506351808 9.06036082,0.506351808 C12.8118617,0.506351808 14.781903,1.97419264 14.781903,1.97419264" id="Path-6"></path>
                                        <path id="b" d="M0.466210729,7.27628774 C0.466210729,7.27628774 3.19024811,2.75878123 9.09512428,2.96502806 C15.0000005,3.17127489 17.4745821,7.17202872 17.4745821,7.17202872" id="Path-7"></path>
                                        <path id="c" d="M2,16.4687762 C2,16.4687762 1.12580828,14.9305411 1.27082278,11.9727304 C1.45871447,8.14036841 5.19587478,5.30175361 9.05270871,5.30175361 C12.9095426,5.30175361 15.0000001,7.82879552 15.8975926,9.33195218 C16.5919575,10.4947729 17.7597991,14.4361492 14.6226101,15.0206592 C12.41268,15.4324056 11.5911303,13.4911155 11.5911303,12.9859143 C11.5911303,11.9727302 11.1054172,10.2336826 9.05270848,10.2336826 C6.99999978,10.2336826 6.11384543,11.8665663 6.4593664,13.7955614 C6.6532895,14.8782069 7.59887942,18.3701197 12.0173963,19.5605638" id="Path-8"></path>
                                        <path id="d" d="M7.0204614,19.6657197 C7.0204614,19.6657197 3.88328263,16.5690127 3.88328268,12.9603117 C3.88328274,9.35161068 6.59923746,7.80642537 9.0076008,7.80642554 C11.4159641,7.8064257 14.1798468,9.55747124 14.1798468,12.759562" id="Path-9"></path>
                                        <path id="e" d="M8.95538742,12.6694189 C8.95538742,12.6694189 9.04883608,18.1288401 15.069217,17.3610597" id="Path-10"></path>
                                    </g>
                                </g>
                            </g>
                        </svg>
                    </div>
                    <div class="tick">
                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130.2 130.2">
                            <circle class="path circle" fill="none" stroke="#ff00b4" stroke-width="6" stroke-miterlimit="10" cx="65.1" cy="65.1" r="62.1"/>
                            <polyline class="path check" fill="none" stroke="#ff00b4" stroke-width="10" stroke-linecap="round" stroke-miterlimit="10" points="100.2,40.2 51.5,88.8 29.8,67.5 "/>
                        </svg>
                    </div>
                    <div class="card">
                        <div class="cardSwipe"></div>
                    </div>
                    <div class="proceedBtnSec">
                        <a href="#getintouch" class="proceedBtn btnStyle hover-filled-slide-right"><span><?php echo $translations['Proceed']?></span></a>
                    </div>
                </div>
            </div>

            <div class="animSec allIcons">
                <div class="pgType gaming leftIcons">
                    <div class="circleIcon"></div>
                    <div class="ttl" >
                      <a href="#getintouch" style="color: black;"><?php echo $translations['iGaming']?></a></div>
                </div>
            </div>

            <div class="animSec allIcons">
                <div class="pgType ecom leftIcons">
                    <div class="circleIcon"></div>
                    <div class="ttl">
                    <a href="#getintouch" style="color: black;"><?php echo $translations['E-commerce']?></a></div>
                </div>
            </div>

            <div class="animSec allIcons">
                <div class="pgType travel leftIcons">
                    <div class="circleIcon"></div>
                    <div class="ttl" >
                    <a href="#getintouch" style="color: black;"><?php echo $translations['Travel & Tickets']?></a></div>
                </div>
            </div>

            <div class="animSec allIcons">
                <div class="pgType forex rightIcons">
                    <div class="circleIcon"></div>
                    <div class="ttl">
                    <a href="#getintouch" style="color: black;"><?php echo $translations['Forex']?></a></div>
                </div>
            </div>

            <div class="animSec allIcons">
                <div class="pgType edu rightIcons">
                    <div class="circleIcon"></div>
                    <div class="ttl">
                    <a href="#getintouch" style="color: black;"><?php echo $translations['E-education']?></a></div>
                </div>
            </div>

            <div class="animSec allIcons">
                <div class="pgType dating rightIcons">
                    <div class="circleIcon"></div>
                    <div class="ttl">
                    <a href="#getintouch" style="color: black;"><?php echo $translations['Dating']?></a></div>
                </div>
            </div>
        </div>
    </section>
    <section class="license-section">
        <div class="license-container">
            <div class="license-info">
            <h2><?php echo $translations['Regulatory Compliance']?></h2>
                <img src="images/msb-logo.png" onclick="openLicense()">
                <p>
                <?php echo $translations['msb_description']; ?>
                </p>
                <p class="reg_number">
                <?php echo $translations['registration_number']; ?>
                </p>
            </div>
        </div>
    </section>
    <section class="whyIG">
        <div class="wrapper">
            <div class="rectangle">
                <div class="whyTxt">
                    <p class="ttl"><?php echo $translations['Why']?> <span>IGPay</span></p>
                    <p class="weBst"><?php echo $translations['We are best, fast and most reliable in the industry.']?></p>
                    <p class="txt"><?php echo $translations['If you have any questions, feedback, or inquiries, please feel free to reach out to us. Our dedicated support team is here to assist you.We value your input and strive to provide excellent customer service. Your satisfaction is important to us, and we look forward to hearing from you soon.']?></p>
                </div>
                <div class="shape">
                    <span class="curve"></span>
                    <div class="recs">
                        <div class="rec one">
                            <div class="recTxt">
                                <span class="number">150<span>+</span></span>
                                <span class="alpbts"><?php echo $translations['Merchants']?></span>
                            </div>
                        </div>
                        <div class="rec two">
                            <div class="recTxt">
                                <span class="number">$10mn<span>+</span></span>
                                <span class="alpbts"><?php echo $translations['Monthly']?></span>
                            </div>
                        </div>
                        <div class="rec three">
                            <div class="recTxt">
                                <span class="number">300mn<span>+</span></span>
                                <span class="alpbts"><?php echo $translations['Payments Processed']?></span>
                            </div>
                        </div>
                        <div class="rec four">
                            <div class="recTxt">
                                <span class="number">1000<span>+</span></span>
                                <span class="alpbts"><?php echo $translations['Transactions Daily']?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="featuresSec">
        <div class="wrapper">
            <div class="circleTxt">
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

    <section class="smartRouting">
        <div class="wrapper">
            <p class="secTtl"><span><?php echo $translations['Integrated.']?></span><span><?php echo $translations['Secure.']?></span><span><?php echo $translations['Seamless.']?></span><span><?php echo $translations['Fast.']?></span></p>
            <p class="secSubTtl"><?php echo $translations['In the constantly changing realm of business, its crucial for merchants to demonstrate flexibility, smoothly incorporating innovative payment solutions while reducing interruptions and financial investments.']?> </p>
            <div class="imgSec">
                <img src="images/smart-routing.png" alt="">
            </div>
        </div>
    </section>
    <?php include('includes/getintouch.php'); ?>
    <?php include('includes/footer.php'); ?>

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
    function openLicense() {
    window.open("https://fintrac-canafe.canada.ca/msb-esm/reg-eng", "_blank");
  }
  </script>
</body>
</html>