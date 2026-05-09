<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Lab | Home</title>

    <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body>
    <?php
        include '../includes/db.php';
        include '../includes/helper.php';
        include '../includes/middleware.php';
        
        session_start();
        $con = getDBConnection();
        $_SESSION["page"] = "user";

        userMiddleware();

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["userId"])){
                $userId = $_POST["userId"];

                $user = getDataFromDB("users", "id", $userId);
                $enrollments = $con->query("
                    SELECT e.grade, c.code, c.name, c.credit
                    FROM enrollments AS e
                    JOIN courses AS c ON e.course_id = c.id
                    WHERE e.user_id = $userId
                    ORDER BY c.code ASC
                ");

                $userName = $user["name"];
                $userEmail = $user["email"];
                $userGPA = $user["gpa"] ?? "N/A";
            }
        } else{
            header("Location: home.php");
        }
    ?>

    <?php 
        include '../layouts/header.php';
    ?>

    <div class="user-container">
        <div class="user-header">
            <h1 class="user-header-title"><?php echo $userName?>'s Details</h1>
        </div>

        <div class="user-info">
            <?php
                $cumlaudeHTML = "";

                if($userGPA != "N/A"){
                    if($userGPA >= 3.91){
                        $cumlaudeHTML = "<div class=\"honors-status summa-cumlaude\">Summa Cumlaude</div>";
                    } else if($userGPA >= 3.76){
                        $cumlaudeHTML = "<div class=\"honors-status magna-cumlaude\">Magna Cumlaude</div>";
                    } else if($userGPA > 3.51){
                        $cumlaudeHTML = "<div class=\"honors-status cumlaude\">Cumlaude</div>";
                    }
                }

                echo $cumlaudeHTML;
            ?>
            
            <div class="user-info-grid">
                <div class="user-info-item">
                    <span class="user-info-label">Name</span>
                    <span class="user-info-value"><?php echo $userName?></span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">Email</span>
                    <span class="user-info-value"><?php echo $userEmail?></span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">GPA</span>
                    <span class="user-info-value user-gpa"><?php echo $userGPA?> / 4.00</span>
                </div>
            </div>
        </div>

        <div class="user-courses-section">
            <div class="user-section-header">
                <h1 class="user-section-title">Courses Taken By <?php echo $userName?></h1>
            </div>

            <div class="user-courses-grid">
                <?php
                    while($row = $enrollments->fetch_assoc()){
                        $courseGrade = $row["grade"];
                        $courseName = $row["name"];
                        $courseCode = $row["code"];
                        $courseCredit = $row["credit"];
                        $userGradeBadge = "";

                        switch($courseGrade){
                            case 'A':
                                $userGradeBadge = "user-grade-A";
                                break;
                            case 'A-':
                                $userGradeBadge = "user-grade-A-minus";
                                break;
                            case 'B+':
                                $userGradeBadge = "user-grade-B-plus";
                                break;
                            case 'B':
                                $userGradeBadge = "user-grade-B";
                                break;
                            case 'B-':
                                $userGradeBadge = "user-grade-B-minus";
                                break;
                            case 'C':
                                $userGradeBadge = "user-grade-C";
                                break;
                            case 'D':
                                $userGradeBadge = "user-grade-D";
                                break;
                            case 'E':
                                $userGradeBadge = "user-grade-E";
                                break;
                            case 'F':
                                $userGradeBadge = "user-grade-F";
                                break;
                        }

                        echo("
                            <div class=\"user-course-card\">
                                <div class=\"user-grade-badge $userGradeBadge\">$courseGrade </div>
                                <div class=\"user-course-code\">$courseCode</div>
                                <div class=\"user-course-name\">$courseName</div>
                                <div class=\"user-course-credit\">Credit $courseCredit</div>
                            </div>
                        ");
                    }
                ?>
            </div>
        </div>
    </div>

</body>
</html>