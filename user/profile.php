<?php

use App\Account;

require_once("../vendor/autoload.php");

$acc = new Account();

if($_SESSION["admin"] === true) {
    header("location:../admin/dashboard");
    exit();
}