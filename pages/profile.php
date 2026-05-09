<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Lab | My Profile</title>

    <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body>
    <?php
        include '../includes/db.php';
        include '../includes/helper.php';
        include '../includes/middleware.php';
        
        session_start();
        $con = getDBConnection();
        $_SESSION["page"] = "profile";

        userMiddleware();

        if($_SERVER['REQUEST_METHOD'] == 'GET') {
            $user = getDataFromDB('users', 'token', $_SESSION["token"]);
        } else if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($_POST["deleteUser"] == "true"){
                $token = $_SESSION["token"];

                $con->query("
                    DELETE FROM users
                    WHERE token = '$token'
                ");

                setcookie(
                    "me",
                    "",
                    time() - 3600,
                    '/'
                );

                $_SESSION = array();

                header("Location: login.php");
            }
        }

    ?>

    <?php 
        include '../layouts/header.php';
    ?>
    
    <div class="profile-container">
        <div class="profile-header">
            <h1>Profile</h1>
        </div>
        
        <div class="profile-info">
            <div class="info-item">
                <span class="info-label">Name:</span>
                <span class="info-value"><?php echo $user["name"] ?></span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Email:</span>
                <span class="info-value"><?php echo $user["email"] ?></span>
            </div>
            
            <div class="info-item">
                <span class="info-label">GPA:</span>
                <span class="info-value"><?php echo $user["gpa"] ?? "N/A" ?></span>
            </div>
            
            <div class="info-item token-item">
                <span class="info-label">Current Token:</span>
                <span class="info-value"><?php echo $user["token"] ?></span>
            </div>
        </div>
        
        <form action="profile.php" method="POST" class="delete-form">
            <input name="deleteUser" value="true" hidden>

            <button class="delete-button">Delete User <?php echo $user["name"]?></button>
        </form>
    </div>

</body>
</html>