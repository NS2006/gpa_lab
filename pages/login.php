<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Lab | Login</title>

    <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body>
    <?php
        include '../includes/db.php';
        include '../includes/helper.php';
        include '../includes/middleware.php';

        
        session_start();
        $con = getDBConnection();
        $message = "";
        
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

        $_SESSION = array();


        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $email = $_POST["userEmail"];
            $password = $_POST["userPassword"];
            
            $user = getDataFromDB("users", "email", $email);
            
            if(isset($user) && isset($password) && password_verify($password, $user["password"])){
                
                $token = generateToken(12);
                
                if(isset($_POST["remember"]) && $_POST["remember"] == true){
                    setcookie(
                        "me",
                        $token,
                        time() + (86400 * 7),
                        '/'
                    );
                }
                
                updateDataInDB('users', 'token', $token, 'id', $user["id"]);

                $_SESSION["token"] = $token;
                header('Location: home.php');
            } else{
                $message = "Wrong credentials";
            }
        }
    ?>

    <div class="center-container">
        <form action="login.php" method="POST" class="form-container" id="loginForm">
            <h1 class="form-title">Login</h1>
            <hr>

            <label for="userEmail" name="userEmail" class="form-label">Email</label>
            <br>
            <input type="text" name="userEmail" id="userEmail" class="form-input">
            <br>

            <label for="userPassword" name="userPassword" class="form-label">Password</label>
            <br>
            <input type="password" name="userPassword" id="userPassword" class="form-input">
            <br>

            <div class="label-checkbox">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember" name="remember">Remember Me</label>
            </div>
            <br>

            <p class="form-error" id="loginFormError">
                <?php echo $message?>
            </p>

            <button type="submit" class="submit-button">Login</button>
            <br>

            <a href="./register.php" class="logreg-a">Don't have an account? Register here!</a>
        </form>
    </div>

    <script src="../assets/scripts/script.js"></script>
</body>
</html>