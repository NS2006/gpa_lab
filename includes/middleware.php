<?php
    function userMiddleware(){
        if(!isValidSessionToken()){
            header('Location: login.php');
            exit();
        }
    }

    function guestMiddleware(){
        if(isValidSessionToken()){
            header('Location: home.php');
            exit();
        }
    }
?>