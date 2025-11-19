<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IGPAY - Privacy Policy</title>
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
    <section class="privacyPolicy">
        <div class="wrapper">
            <h2><?php echo $translations['Privacy Policy']?></h2>
            <fieldset>
                <legend><?php echo $translations['PRIVACY POLICY']?></legend>
                <p><?php echo $translations['Welcome to IGpay LLC, where shielding your own and business data is our main concern. This Security Strategy frames how Igpay treats actually recognizable data accumulated from dealers (alluded to as traders or you) using our installment passage administrations and the purchaser data procured during our business tasks. It likewise addresses by and by recognizable data shared by Igpays colleagues and relates to our site: http://www.Igpay.io, claimed and worked by Igpay Arrangements, Inc.']?></p>
                <p><?php echo $translations['This Policy does not extend to the practices of companies outside Igpays ownership or control, or individuals not employed or managed by Igpay.']?></p>
            </fieldset>

            <fieldset>
                <legend><?php echo $translations['INFORMATION COLLECTION AND USE']?></legend>
                <p><?php echo $translations['Igpay Solutions, in collaboration with business partners, collects various levels of personal and business information, including names, emails, phone numbers, business addresses, IP addresses, device details, banking information, drivers license numbers, dates of birth, biometrics (including photos), business affiliations, networks, personal preferences, and credit references. This information, varying in sensitivity, is encrypted to ensure the utmost security for our business partners.']?></p>
                <p><?php echo $translations['Igpay gathers personally identifiable information during the registration process for a Igpay merchant account and when using specific Igpay products and services. Additionally, Igpay may receive such information from resellers and other business partners. Upon registration, we request contact information (such as name, address, and email) and business-related details, along with billing information such as bank account or credit card numbers.']?></p>
                <p><?php echo $translations['During payment transaction processing, we typically receive transaction-related information from merchants or financial institutions, including payment details provided by consumers. Igpay does not directly acquire information from consumers through the www.Igpayinc.com website. We do not sell personally identifiable information to third parties.']?></p>
                <p><?php echo $translations['The personally identifiable information acquired during payment transactions depends on transaction nature and how merchants or financial institutions utilize our payment services. It may include transaction amount, consumer name, credit card number, expiration date, checking account number, billing address, phone number, and shipping address.']?></p>
                <p><?php echo $translations['Igpay utilizes collected information to fulfill product and service requests, process payment transactions, facilitate billing, and deliver payment gateway and merchant processing services. Personally identifiable consumer information is strictly used for payment transaction processing and not for other purposes. Igpay neither provides services nor sells products to children and does not knowingly collect personally identifiable information from individuals under 13 years of age.']?></p>
            </fieldset>

            <fieldset>
                <legend><?php echo $translations['PASSIVE COLLECTION']?></legend>
                <p><?php echo $translations['Similar to most websites, we automatically gather specific information, including Internet protocol (IP) addresses, browser type, Internet service provider (ISP), referring/exit pages, viewed files (e.g., HTML pages, graphics), operating system, date/time stamp, and clickstream data. This information aids in trend analysis and site administration.']?></p>
            </fieldset>

            <fieldset>
                <legend><?php echo $translations['INFORMATION SHARING AND DISCLOSURE']?></legend>
                <p><?php echo $translations['Data is never shared for research or sold to marketing firms without explicit permission. Igpay Solutions does not disclose data without the written consent of our business partners. Personally identifiable consumer information is shared with third parties (e.g., banks and credit card processors) only as required for Igpay to provide payment-processing services and prevent fraud.']?></p>
                <p><?php echo $translations['We may release personally identifiable information in response to legal requirements, such as subpoenas, to enforce agreements, protect rights, property, or safety, or for fraud protection and risk reduction by exchanging information with other organizations.']?></p>
                <p><?php echo $translations['In certain situations, Igpay may disclose personal data in response to lawful requests by public authorities, including those related to national security or law enforcement.']?></p>
                <p><?php echo $translations['In the unlikely event of Igpays acquisition, merchant account information may be transferred. Merchants will be notified via email and/or a prominent notice on our website regarding changes in ownership or uses of personally identifiable information, along with any choices they may have.']?></p>
                <p><?php echo $translations['For inquiries or concerns about this Privacy Policy, please contact us at']?> <a href="mailto:bd@igpay.io">bd@igpay.io</a></p>
            </fieldset>
        </div>
    </section>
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