<?php

use App\{Account, Base};

require_once("../vendor/autoload.php");

$user = new Account();

$html = new Base(
    "Cera - Login", 
    "../", 
    "User login for Cera account", 
    "Scented Candles, Candle Shop, Small Business"
);

$html->renderHtmlStart();

foreach ($_SESSION as $key => $value)
    echo $key ."-". $value ." ";

if(!empty($_SESSION["admin"]) && $_SESSION["admin"] === true) {
    header("location:../admin/dashboard");
    exit();
}

if(!empty($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    header("location:../user/profile");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $required = ["email", "password"];
    
    foreach ($required as $field) {
        $value = $_POST[$field] ?? "";

        if (trim($value) === "") {
            $_SESSION["error"] = $field;
            header("location: login?e=missing" . $field);
            exit();
        }
    }

    $email = strip_tags(filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL));
    $password = filter_input(INPUT_POST,"password", FILTER_UNSAFE_RAW);

     $user->login($email, $password);
}

$html->renderMetas();
$html->renderLinks();
$html->renderHeader("Login"); 

// Display and clear session errors after headers/links are loaded so modal styles work properly
if (!empty($_SESSION["error"])) {
    $html->renderNotificationModal("Field " . $_SESSION["error"] . " is required");
    unset($_SESSION["error"]);
}

$error = $_GET['e'] ?? '';

if (isset($error) && isset($GLOBALS["errorMessages"][$error]))
    $html->renderNotificationModal($GLOBALS["errorMessages"][$error]);

?>

<main class="auth-wrapper">
    <div class="auth-card hero">
        <h1>Welcome Back</h1>
        <p class="auth-subtitle">Log in to your Cera account to manage orders and early drops.</p>

        <form action="login" method="POST">
            <div class="form-group">
                <label for="email">Email Address<span style="color: red">*</span></label>
                <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password<span style="color: red">*</span></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-primary btn-full" style="margin-top: 0.5rem;">Log In</button>
        </form>

        <p class="auth-footer-text">
            Don't have an account? <a href="signup" class="form-link">Sign up</a>
        </p>
    </div>
</main>

<?php
$html->renderFooter();
$html->renderHtmlEnd();
?>