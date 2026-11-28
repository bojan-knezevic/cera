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
        if(!empty($_SESSION["admin"]) && $_SESSION["admin"] === true) {
            header("location" . $pathAdjustment . "admin/dashboard");
            exit();
        }

        if(!empty($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
            header("location:" . $pathAdjustment . "user/profile");
            exit();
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
            $_SESSION['name'] = $userDataArray['first_name'] . " " . $userDataArray['last_name'];
            $_SESSION['address'] = $userDataArray['address'];
            $_SESSION['phone'] = $userDataArray['phone']; 
            $_SESSION['admin'] = $userDataArray['admin'];

            if($userDataArray["admin"]) {
                $_SESSION["admin"] = true;
                header("location:../admin/dashboard");
            }  
            else {
                header("location../user/profile");
            }
            exit();
        }
        else {
            header("location:login?e=invalid-credentials");
            exit();
        }
    }

    /**
     * Logout user
     * @return never
     */
    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('location:../home');
        exit();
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

    /**
     * Activates user account if their key matches the key in the database
     * @param string $email
     * @param string $key
     * @return bool
     */
    public function activateAccount(string $email, string $key): bool {
        $stmt = $GLOBALS["pdo"]->prepare("SELECT user_key FROM users WHERE email = ?");

        $stmt->execute([$email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['user_key'] === $key) {
            $update = $GLOBALS['pdo']->prepare("UPDATE users SET active = 1 WHERE email = ?");
            
            return $update->execute([$email]);
        }
            
        return false;
    }
    public function isActive(string $email) {
        $stmt = $GLOBALS["pdo"]->prepare("SELECT active FROM users WHERE email = ?");

        $stmt->execute([$email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['active']; 
    }
}