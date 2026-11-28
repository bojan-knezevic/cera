<?php 

use App\Account;

require_once("../vendor/autoload.php");

$user = new Account();

$email = $_GET["email"];

$key = $_GET["code"];


if(!($user->checkUser($email))) {
    header("location:signup"); 
    exit();
}

if($user->isActive($email)) {
    header("location:login?e=already-activated"); 
    exit();
}

if($user->activateAccount($email, $key)) {
    header("location:login?e=activated"); 
    exit();
}
header("location:../home?e=unable-to-activate");
exit();