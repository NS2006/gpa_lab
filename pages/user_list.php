<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Lab | User List</title>

    <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body>
    <?php
        include '../includes/db.php';
        include '../includes/helper.php';
        include '../includes/middleware.php';
        
        session_start();
        $con = getDBConnection();
        $_SESSION["page"] = "user_list";

        userMiddleware();

        $users = $con->query("
            SELECT * FROM users
            WHERE id != 1
        ");
    ?>

    <?php 
        include '../layouts/header.php';
    ?>

    <div class="user-container">
        <div class="user-header">
            <h1>User List</h1>
        </div>

        <div class="user-grid">
            <?php
                while($row = $users->fetch_assoc()){
                    $currUserId = $row["id"];
                    $currUserName = $row["name"];
                    $currUserEmail = $row["email"];
                    $currUserGPA = $row["gpa"] ?? "N/A";

                    $data = $con->query("
                        SELECT COUNT(e.id) AS totalCourse, SUM(c.credit) AS totalCredit
                        FROM enrollments AS e
                        JOIN courses AS c ON e.course_id = c.id
                        WHERE e.user_id = $currUserId
                    ")->fetch_assoc();

                    $totalCourse = $data["totalCourse"] ?? 0;
                    $totalCredit = $data["totalCredit"] ?? 0;

                    echo("
                        <form action=\"user.php\" method=\"POST\" class=\"user-card-form\">
                            <input name=\"userId\" value=\"$currUserId\" hidden>    
                            <div class=\"user-card\">
                                <button type=\"submit\" class=\"user-card-button\">
                                    <h3 class=\"user-name-users\">$currUserName</h3>
                                    <div class=\"user-detail\">
                                        <span class=\"user-label\">ID:</span>
                                        <span class=\"user-value user-id\">$currUserId</span>
                                    </div>
                                    <div class=\"user-detail\">
                                        <span class=\"user-label\">Email:</span>
                                        <span class=\"user-value user-email\">$currUserEmail</span>
                                    </div>
                                    <div class=\"user-detail\">
                                        <span class=\"user-label\">GPA:</span>
                                        <span class=\"user-value user-gpa-users\">$currUserGPA</span>
                                    </div>
                                    <div class=\"user-detail\">
                                        <span class=\"user-label\">Total Credit:</span>
                                        <span class=\"user-value user-credits\">$totalCredit</span>
                                    </div>
                                    <div class=\"user-detail\">
                                        <span class=\"user-label\">Total Course:</span>
                                        <span class=\"user-value user-courses\">$totalCourse</span>
                                    </div>
                                </button>
                            </div>
                        </form>
                    ");
                }
            ?>
        </div>
    </div>

</body>
</html>