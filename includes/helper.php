<?php
    function generateToken($n) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        
        do{
            $token = '';

            for ($i = 0; $i < $n; $i++) {
                $randomIndex = random_int(0, strlen($chars) - 1);
                
                $token .= $chars[$randomIndex];
            }
        }while(isDataExistInDB('users', 'token', $token));

        return $token;
    }

    function isValidSessionToken(){
        if(!isset($_SESSION["token"])){
            return false;
        }

        $token = $_SESSION["token"];

        return isDataExistInDB("users", "token", $token);
    }

    function isAdmin(){
        $user = getDataFromDB('users', 'token', $_SESSION["token"]);

        return $user["id"] == 1;
    }
?>