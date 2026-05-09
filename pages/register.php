<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>

    <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body>
    <?php
        include "../includes/db.php";
        include "../includes/helper.php";
        include "../includes/middleware.php";

        session_start();
        $con = getDBConnection();
        $message = "";
        $isError = false;

        if(isset($_COOKIE["me"])){
            $_SESSION["token"] = $_COOKIE["me"];
        }
        
        guestMiddleware();

        setcookie(
            "me",
            "",
            time() - 3600,
            '/'
        );

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $name = $_POST["userName"];
            $email = $_POST["userEmail"];
            $password = $_POST["userPassword"];

            if(!isDataExistInDB("users", "email", $email)){
                if(isset($name) && isset($email) && isset($password)){    
                    $hashPassword = password_hash($password, PASSWORD_DEFAULT);

                    $con->query("
                        INSERT INTO users(email, name, password)
                        VALUES ('$email', '$name', '$hashPassword')
                    ");
    
                    $message = "Successfully created new user";
                }
            } else{
                $isError = true;
                $message = "This email address is already registered";
            }

        }
    ?>

    <div class="center-container">
        <form action="register.php" method="POST" class="form-container" id="registerForm">
            <h1 class="form-title">Register</h1>
            <hr>

            <label for="userName" name="userName" class="form-label">Name</label>
            <br>
            <input type="text" name="userName" id="userName" class="form-input">
            <br>

            <label for="userEmail" name="userEmail" class="form-label">Email</label>
            <br>
            <input type="text" name="userEmail" id="userEmail" class="form-input">
            <br>

            <label for="userPassword" name="userPassword" class="form-label">Password</label>
            <br>
            <input type="password" name="userPassword" id="userPassword" class="form-input">
            <br>
            <p 
                class="form-<?php
                    echo $isError ? "error" : "success"
                ?>" id="registerFormError">
                <?php echo $message?>
            </p>

            <button type="submit" class="submit-button">Register</button>
            <br>

            <a href="./login.php" class="logreg-a">Have an account? Login here!</a>
        </form>
    </div>

    <script src="../assets/scripts/script.js">
        const registerForm = document.getElementById('registerForm');
        
        registerForm.addEventListener('submit', function(event) {
            if (!validateRegisterForm()) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>