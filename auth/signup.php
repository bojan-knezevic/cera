<?php

use App\{Account, Base, Mailer};

require_once("../vendor/autoload.php");

$user = new Account();

$html = new Base(
    "Cera - Signup", 
    "../", 
    "User signup for Cera account", 
    "Scented Candles, Candle Shop, Small Business"
);

$user->loginCheck($html->pathAdjustment);


$html->renderHtmlStart();

$html->renderMetas();
$html->renderLinks();
$html->renderHeader("Signup");

$error = $_GET['e'] ?? '';

if (isset($error) && isset($GLOBALS["errorMessages"][$error]))
    $html->renderNotificationModal($GLOBALS["errorMessages"][$error]);

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $required = ["firstName", "lastName", "email", "password", "confirmPassword"];
    
    foreach ($required as $field) {
        
        $value = $_POST[$field];

        if($value === "") {
            $_SESSION["error"] = $field;
            header("location:signup?e=missing" . $field);
            exit();
        }
    }
    
    if(!empty($_SESSION["error"])) {
        $html->renderNotificationModal("Field" . $_SESSION["error"] . " is required");
    }
    
    $firstName = strip_tags(filter_input(INPUT_POST,"firstName", FILTER_UNSAFE_RAW));
    $lastName = strip_tags(filter_input(INPUT_POST,"lastName", FILTER_UNSAFE_RAW));
    $email = strip_tags(filter_input(INPUT_POST,"email", FILTER_SANITIZE_EMAIL));
    $password = filter_input(INPUT_POST,"password", FILTER_UNSAFE_RAW);
    $confirmPassword = filter_input(INPUT_POST,"confirmPassword", FILTER_UNSAFE_RAW);
    $address = strip_tags(filter_input(INPUT_POST,"address", FILTER_UNSAFE_RAW));
    $phone = strip_tags(filter_input(INPUT_POST, "phone", FILTER_UNSAFE_RAW));

    if($user->checkUser($email)) {

        // Remove expired unactivated account for this email before login or re-registration
            $cleanup = $GLOBALS['pdo']->prepare(
            "DELETE FROM `users`
            WHERE `email` = :email
            AND `active` = 0
            AND `created_at` < (NOW() - INTERVAL 24 HOUR)"
                );
            
            if(!($cleanup->execute(['email' => $email]))) {
                header("location:signup?e=already-registered");
                exit();
            }
    }

    $key = generateActivationKey($email);

    $user->addUser($firstName, $lastName, $email, $password, $address, $phone, $key);


    $mail = new Mailer();

    
    if($mail->sendActivationEmail($email, $firstName, $lastName, generateActivationLink($email, $key)))
        $html->renderNotificationModal("Activation e-mail sent successfully!");

    /*if($mail->sendWelcomeEmail($email, $firstName, $lastName))
        $html->renderNotificationModal("Account Successfully Registered!");*/

} 

?>

<main class="auth-wrapper">
    <div class="auth-card hero">
        <h1>Create Account</h1>
        <p class="auth-subtitle">Join Cera for early access to seasonal drops.</p>

        <form action="signup" method="POST">
            <div class="form-group">
                <label for="firstName">First Name<span style="color: red">*</span> </label>
                <input type="text" id="firstName" name="firstName" class="form-control" placeholder="Enter your first name" required>
            </div>

            <div class="form-group">
                <label for="lastName">Last Name<span style="color: red">*</span></label>
                <input type="text" id="lastName" name="lastName" class="form-control" placeholder="Enter your last name">
            </div>

            <div class="form-group">
                <label for="email">Email Address<span style="color: red">*</span></label>
                <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label for="signupAddress">Home Address</label>
                <input type="text" id="address" name="address" class="form-control" placeholder="Enter your address">
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter your phone number">
            </div>

            <div class="form-group">
                <label for="password">Password<span style="color: red">*</span></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Create a strong password" required>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password<span style="color: red">*</span></label>
                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Repeat your password" required>
            </div>

            <button type="submit" class="btn-primary btn-full" style="margin-top: 0.5rem;">Sign Up</button>
        </form>

        <p class="auth-footer-text">
            Already have an account? <a href="<?php echo $html->pathAdjustment; ?>login.php" class="form-link">Log in</a>
        </p>
    </div>
</main>
<?php
$html->renderFooter();
$html->renderHtmlEnd();

?>