<?php

namespace App;

session_start();

use PDO;

class Account extends Database {

    /**
     * Checks session if the current user is logged in
     * @param string $pathAdjustment
     * @return void
     */
    public function loginCheck(string $pathAdjustment): void {
        if(!empty($_SESSION["logged_in"]) && $_SESSION["logged_in"] == 1) {
            header("location:" . $pathAdjustment . "home");
            exit;
        }
    }

    /**
     * Authenticates credentials and logs the user in.
     * @param string $email
     * @param string $password
     * @return void
     */
    public function login(string $email, string $password): void
    {
        $stmt = $GLOBALS["pdo"] -> prepare("SELECT * FROM users WHERE email = ?");
        
        $stmt->execute([$email]);

        $userDataArray = $stmt->fetch(PDO::FETCH_ASSOC); 

        if(!empty($userDataArray) && password_verify($password, $userDataArray["password"])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['id'] = $userDataArray['id'];
            $_SESSION['email'] = $userDataArray['email'];

            if($userDataArray["admin"]) {
                $_SESSION["admin"] = true;
                header("location:../admin");
            }  
            else {
                header("location../user");
            }
        }
    }

    /**
     * Checks if a user is an Admin
     * @param string $email
     * @return bool
     */
    public function isAdmin(string $email): bool {
        $stmt = $GLOBALS["pdo"]->prepare("SELECT admin WHERE email = ? AND admin =  1");

        $stmt->execute([$email]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        echo $result; //test

        return !empty($result) && $result;
    }
}