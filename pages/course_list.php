<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Lab | Course List</title>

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
        $isError = null;
        $_SESSION["page"] = "course_list";

        userMiddleware();

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST["courseCode"]) && isset($_POST["courseCredit"]) && isset($_POST["courseName"])){
                $courseCode = $_POST["courseCode"];
                $courseName = $_POST["courseName"];
                $courseCredit = $_POST["courseCredit"];

                if(!isDataExistInDB('courses', 'code', $courseCode)){
                    $con->query("
                        INSERT INTO courses(code, name, credit)
                        VALUES ('$courseCode', '$courseName', $courseCredit)
                    ");

                    $isError = false;
                    $message = "Successfully created new course";
                } else{
                    $isError = true;
                    $message = "This course code is already registered";
                }
            }

            if(isset($_POST["deleteCourse"]) && $_POST["deleteCourse"] == "true" && isset($_POST["courseCode"])){
                $courseCode = $_POST["courseCode"];

                $con->query("
                    DELETE FROM courses
                    WHERE code = '$courseCode'
                ");
            }
        }

        $results = $con->query("
            SELECT * FROM courses
            ORDER BY code ASC
        ");
    ?>

    <?php 
        include '../layouts/header.php';
    ?>

    <div class="course-container">
        <div class="page-header">
            <h1>Course List</h1>

            <?php 
                echo isAdmin() 
                ? " <a href=\"#courseForm\" class=\"register-link\">Register New Course</a>"
                : "";
            ?>

        </div>

        <div class="course-list">
            <?php
                $i = 1;
                while($row = $results->fetch_assoc()){
                    $courseName = $row["name"];
                    $courseCode = $row["code"];
                    $courseCredit = $row["credit"];

                    $deleteButton = isAdmin() ? "
                                    <form action=\"course_list.php\" method=\"POST\" class=\"course-delete\">
                                        <input value=\"true\" name=\"deleteCourse\" hidden>
                                        <input value=\"$courseCode\" name=\"courseCode\" hidden>

                                        <button type=\"submit\">
                                            <img src=\"../assets/images/delete.png\" alt=\"Delete\">
                                        </button>
                                    </form>
                                    " : "";

                    echo("
                        <div class=\"course-card\">
                            $deleteButton
                            <div class=\"course-number\">#$i</div>
                            <h3 class=\"course-name\">$courseName</h3>
                            <p class=\"course-code\">$courseCode</p>
                            <span class=\"course-credit\">Credit: $courseCredit</span>
                        </div>
                    ");
                    
                    $i++;
                }
            ?>
        </div>

        <?php 
        $message = isset($isError) ? 
                ($isError 
                ? "
                    <div class=\"error-message\">
                        $message
                    </div>
                " : "
                    <div class=\"success-message\">
                        $message
                    </div>
                ")
        : "";

        $newCourseForm = isAdmin() ? "
            <form action=\"course_list.php\" method=\"POST\" id=\"courseForm\" class=\"course-form\">
                <div class=\"form-header\">
                    <h1>New Course</h1>
                </div>
                
                <div class=\"form-group\">
                    <label for=\"courseCode\">Course Code</label>
                    <input type=\"text\" name=\"courseCode\" id=\"courseCode\">
                </div>
                
                <div class=\"form-group\">
                    <label for=\"courseName\">Course Name</label>
                    <input type=\"text\" name=\"courseName\" id=\"courseName\">
                </div>
                
                <div class=\"form-group\">
                    <label for=\"courseCredit\">Course Credit</label>
                    <input type=\"number\" name=\"courseCredit\" id=\"courseCredit\">
                </div>

                $message

                <div class=\"error-message\" id=\"courseFormError\" hidden>
                </div>

                <button type=\"submit\" class=\"submit-button\">Register</button>
            </form>
        " : "";

        echo $newCourseForm;
        ?>
    </div>

    <script src="../assets/scripts/script.js"></script>
</body>
</html>