<section class="getInTouch" id="getintouch">
    <div class="wrapper">
        <div class="getInSec">
            <div class="getInContents">
                <p class="ttl"><?php echo $translations['Get In Touch']?></p>
                <p><a href="mailto:bd@igpay.io" class="igpEmail">bd@igpay.io</a></p>
                <div class="getInForm">
                    <form action="" method="POST" id="contactForm">
                        <input type="text" placeholder="<?php echo $translations['Name']?>" name="name" required>
                        <input type="email" placeholder="<?php echo $translations['Email']?>" name="email" id="email" required>
                        <span id="emailError" style="color: red; display: none;"><?php echo $translations['Please enter a valid email address.']?></span>
                        <textarea name="message" placeholder="<?php echo $translations['Message']?>" id="" rows="5" required></textarea>
                        <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response">
                        <input type="submit" value="<?php echo $translations['Submit']?>" class="submitBtn" name="send">
                    </form>
                    <!-- <div id="formMessage" class="form-message"></div> -->
                </div>
            </div>
            <div class="location">
                <div class="gradientBg">
                    <div class="circleOne"></div>
                    <div class="circleTwo"></div>
                    <div class="address">
                        <p class="ttl"><?php echo $translations['Office Location:']?></p>
                        <p>Yerznkyan 57, Yerevan, Armenia</p>
                    </div>
                    <div class="numbers">
                        <p class="ttl"><?php echo $translations['Contact Info']?></p>
                        <p><?php echo $translations['Phone:']?><br>
                        +374 95 65 21 97</p><br>
                        <p><?php echo $translations['Email:']?><a href="mailto:bd@igpay.io">bd@igpay.io</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://www.google.com/recaptcha/api.js?render=6LfUMBEqAAAAAOwH55Ck2VtVg8kEk2LA87KpahzE"></script>
<script>
    grecaptcha.ready(function() {
        grecaptcha.execute('6LfUMBEqAAAAAOwH55Ck2VtVg8kEk2LA87KpahzE', {action: 'submit'}).then(function(token) {
            document.getElementById('g-recaptcha-response').value = token;
        });
    });

    // document.getElementById('contactForm').addEventListener('submit', function(event) {
    //     var emailField = document.getElementById('email');
    //     var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    //     var emailError = document.getElementById('emailError');
    //     if (!emailPattern.test(emailField.value)) {
    //         emailError.style.display = 'inline';
    //         event.preventDefault();
    //     } else {
    //         emailError.style.display = 'none';
    //     }
    // });
</script>
<style>
    .form-message {
    display: none; /* Initially hidden */
    margin-top: 10px;
    padding: 10px 20px;
    border-radius: 5px;
    text-align: center;
    font-weight: bold;
    cursor: pointer;
}

.form-message.success {
    background-color: #4CAF50; /* Green */
    color: white;
}

.form-message.error {
    background-color: #f44336; /* Red */
    color: white;
}

</style>
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$formMessage = '';
$formMessageClass = '';

if (isset($_POST['send'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];
    $recaptchaResponse = $_POST['g-recaptcha-response'];

    // Verify reCAPTCHA
    $secretKey = '6LfUMBEqAAAAAG-K9InsyYP6EksJp1iDF0zPNJGx';
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse");
    $responseKeys = json_decode($response, true);

    if (intval($responseKeys["success"]) !== 1 || $responseKeys["score"] < 0.5) {
        $formMessage = 'Please verify that you are not a robot.';
        $formMessageClass = 'error';
    } else {
        // Load Composer's autoloader
        require 'PHPMailer/Exception.php';
        require 'PHPMailer/PHPMailer.php';
        require 'PHPMailer/SMTP.php';

        // Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'bd@igpay.io';
            $mail->Password   = 'gzazifaqdhniiqdd';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            // Recipients
            $mail->setFrom('bd@igpay.io', 'Website');
            $mail->addAddress('bd@igpay.io', 'Website');

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Message from igpay website.';
            $mail->Body    = "Name - $name <br> Email - $email <br> Message - $msg";

            $mail->send();
            $formMessage = 'Message has been sent';
            $formMessageClass = 'success';
        } catch (Exception $e) {
            $formMessage = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            $formMessageClass = 'error';
        }
    }
}
?>

<!-- <script>
    var formMessage = '<?php echo $formMessage; ?>';
    var formMessageClass = '<?php echo $formMessageClass; ?>';
    if (formMessage) {
        var formMessageElement = document.getElementById('formMessage');
        formMessageElement.innerHTML = formMessage;
        formMessageElement.className += ' ' + formMessageClass;
        formMessageElement.style.display = 'block';
    }
</script> -->
