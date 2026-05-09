<?php
    $currPage = $_SESSION["page"] ?? "";

    if(!isset($_SESSION["username"])){
        $_SESSION["username"] = getDataFromDB('users', 'token', $_SESSION["token"])["name"];
    }

    $username = $_SESSION["username"] ?? "Guest";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["logout"]) && $_POST["logout"] == "true"){
            setcookie(
                "me",
                "",
                time() - 3600,
                '/'
            );

            $_SESSION["token"] = "";

            header('Location: login.php');
        }
    }

    $courses = $con->query("
        SELECT * FROM courses
    ");
?>

<header class="header">
    <div class="header-left">
        <a href="../pages/home.php" class="brand">GPA Lab</a>
    </div>

    <div class="header-middle">
        <a href="../pages/home.php" class="nav-link">
            <div class="navbar <?php echo $currPage == "home" ? "navbar-active" : "" ?>">    
                <div class="navbar-img">
                    <img src="../assets/images/home.png" alt="Home">
                </div>
                <p>Home</p>
            </div>
        </a>

        <a href="../pages/course_list.php" class="nav-link">
            <div class="navbar <?php echo $currPage == "course_list" ? "navbar-active" : "" ?>">
                <div class="navbar-img">
                    <img src="../assets/images/courses.png" alt="Courses">
                </div>
                <p>Courses</p>
            </div>
        </a>

        <?php
            if(isAdmin()){
                $active = $currPage == "user_list" ? "navbar-active" : "";

                echo("
                    <a href=\"../pages/user_list.php\" class=\"nav-link\">
                        <div class=\"navbar $active\">
                            <div class=\"navbar-img\">
                                <img src=\"../assets/images/users.png\" alt=\"Users\">
                            </div>
                            <p>Users</p>
                        </div>
                    </a>
                ");
            } else{
                $active = $currPage == "profile" ? "navbar-active" : "";

                echo("
                    <a href=\"../pages/profile.php\" class=\"nav-link\">
                        <div class=\"navbar $active\">
                            <div class=\"navbar-img\">
                                <img src=\"../assets/images/profile.png\" alt=\"Profile\">
                            </div>
                            <p>Profile</p>
                        </div>
                    </a>
                ");
            }
        ?>
    </div>

    <div class="header-right">
        <p class="user-greeting"><?php echo $username?></p>

        <form action="<?php echo $_SESSION["page"] . ".php" ?>" method="POST" class="logout-form">
            <input hidden name="logout" value="true">
            <button type="submit" class="header-logout">
                <img src="../assets/images/logout.png" alt="Log Out">
            </button>
        </form>
    </div>
</header>