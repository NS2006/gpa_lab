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
        $_SESSION["page"] = "home";

        userMiddleware();

        $user = getDataFromDB('users', 'token', $_SESSION["token"]);
        $userId = $user["id"];
        $userName = $user["name"];

        $message = "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["courseId"]) && isset($_POST["grade"])){
                $grade = $_POST["grade"];
                $courseId = $_POST["courseId"];

                if($grade != "option" && $courseId != "option"){
                    $con->query("
                        INSERT INTO enrollments(grade, user_id, course_id)
                        VALUES ('$grade', $userId, $courseId)
                    ");

                    $message = "Successfully added new course";
                }
            }

            if(isset($_POST["removeCourse"]) && isset($_POST["courseId"])){
                $courseId = $_POST["courseId"];
                
                $con->query("
                    DELETE FROM enrollments
                    WHERE course_id = $courseId AND user_id = $userId
                ");
            }

            calculateUserGPA($userId);
        }

        $userGPA = getDataFromDB('users', 'id', $userId)["gpa"] ?? "N/A";

        $courseList = $con->query("
            SELECT c.id, c.name FROM courses AS c
            WHERE c.id NOT IN (
                    SELECT e.course_id 
                    FROM enrollments AS e 
                    WHERE e.user_id = $userId
            )
            ORDER BY c.name ASC
        ");

        $enrollmentList = $con->query("
            SELECT c.id, e.grade, c.code, c.name, c.credit 
            FROM `enrollments` AS e
            JOIN courses AS c ON c.id = e.course_id
            WHERE e.user_id = $userId
            ORDER BY c.code ASC
        ");
    ?>

    <?php 
        include '../layouts/header.php';
    ?>

    <?php 
        if(!isAdmin()){
            $cumlaudeHTML = "";
            if($userGPA != "N/A"){
                if($userGPA >= 3.91){
                    $cumlaudeHTML = "<h3 class=\"user-status summa-cumlaude\">Summa Cumlaude</h3>";
                } else if($userGPA >= 3.76){
                    $cumlaudeHTML = "<h3 class=\"user-status magna-cumlaude\">Magna Cumlaude</h3>";
                } else if($userGPA > 3.51){
                    $cumlaudeHTML = "<h3 class=\"user-status cumlaude\">Cumlaude</h3>";
                }
            }

            $currId = 1;
            $enrollmentHTML = "";
            while($row = $enrollmentList->fetch_assoc()){
                $courseId = $row["id"];
                $courseCode = $row["code"];
                $courseName = $row["name"];
                $courseCredit = $row["credit"];
                $grade = $row["grade"];

                $enrollmentHTML .= "
                    <div class=\"table-row\">
                        <div class=\"table-cell\">$currId</div>
                        <div class=\"table-cell\">$courseCode</div>
                        <div class=\"table-cell\">$courseName</div>
                        <div class=\"table-cell\">$courseCredit</div>
                        <div class=\"table-cell grade-cell\">$grade</div>

                        <form action=\"home.php\" method=\"POST\">
                            <input value=\"true\" name=\"removeCourse\" hidden>

                            <input value=\"$courseId\" name=\"courseId\" hidden>

                            <button type=\"submit\">
                                <img src=\"../assets/images/delete.png\" alt=\"Delete\">
                            </button>
                        </form>
                    </div>
                ";

                $currId++;
            }

            $courseOptionHTML = "";

            while($row = $courseList->fetch_assoc()){
                $courseId = $row["id"];
                $courseName = $row["name"];

                $courseOptionHTML .= "
                    <option value=\"$courseId\">
                        $courseName
                    </option>
                ";
            }

            $messageHTML = $message ? "
                <div class=\"success-message\">
                    $message
                </div>
            " : "";

            echo("
        <div class=\"home-container\">
            <div class=\"home-header\">
                <h1>Home</h1>
            </div>
            <div class=\"user-stats\">
                <h1 class=\"user-name\">$userName</h1>
                <div class=\"user-gpa-container\">
                    <p class=\"user-gpa-label\">Your GPA is</p>
                    <h2 class=\"user-home-gpa\">$userGPA</h2>
                    <p class=\"user-gpa-label\">out of 4.0</p>
                </div>

                $cumlaudeHTML
            </div>

            <div class=\"enrollment-section\">
                <div class=\"section-header\">
                    <h1>Your Courses</h1>
                    <a href=\"#enrollmentForm\" class=\"add-course-link\">Add new course</a>
                </div>

                <div class=\"enrollment-table\">
                    <div class=\"table-header\">
                        <div class=\"table-cell\">ID</div>
                        <div class=\"table-cell\">Course Code</div>
                        <div class=\"table-cell\">Course Name</div>
                        <div class=\"table-cell\">Credit</div>
                        <div class=\"table-cell\">Grade</div>
                        <div class=\"table-cell\">Action</div>
                    </div>
                    
                    $enrollmentHTML
                </div>
            </div>

            <form action=\"home.php\" method=\"POST\" id=\"enrollmentForm\" class=\"enroll-form\">
                <div class=\"form-header\">
                    <h1>Add New Course</h1>
                </div>
                
                <div class=\"form-row\">
                    <div class=\"form-group\">
                        <label for=\"course\">Course</label>
                        <select name=\"courseId\" id=\"courseId\">
                            <option value=\"option\">Select the course</option>
                            $courseOptionHTML
                        </select>
                    </div>
                    
                    <div class=\"form-group\">
                        <label for=\"grade\">Grade</label>
                        <select name=\"grade\" id=\"grade\">
                            <option value=\"option\">Select the grade</option>
                            <option value=\"A\">A</option>
                            <option value=\"A-\">A-</option>
                            <option value=\"B+\">B+</option>
                            <option value=\"B\">B</option>
                            <option value=\"B-\">B-</option>
                            <option value=\"C\">C</option>
                            <option value=\"D\">D</option>
                            <option value=\"E\">E</option>
                            <option value=\"F\">F</option>
                        </select>
                    </div>
                    
                    <button type=\"submit\" class=\"submit-button\">Add</button>
                </div>

                $messageHTML
                
                <div class=\"error-message\" id=\"enrollmentFormError\" hidden>
                </div>
            </form>
        </div>
            ");
        } else{
            $data = $con->query("
                SELECT COUNT(id) AS totalStudent, AVG(gpa) AS averageGPA
                FROM users
                WHERE id != 1
            ")->fetch_assoc();

            $totalStudent = $data["totalStudent"] ?? 0;
            $averageGPA = round($data["averageGPA"], 2) ?? 0;


            $data = $con->query("
                SELECT COUNT(id) AS totalCourse, SUM(credit) AS totalCredit
                FROM courses
            ")->fetch_assoc();

            $totalCourse = $data["totalCourse"] ?? 0;
            $totalCredit = $data["totalCredit"] ?? 0;


            $data = $con->query("
                SELECT id, name, gpa
                FROM users
                WHERE gpa = (
                    SELECT MAX(gpa) FROM `users`
                )
            ")->fetch_assoc();

            $highestStudentId = $data["id"] ?? "N/A";
            $highestStudentName = $data["name"] ?? "N/A";
            $highestStudentGPA = $data["gpa"] ?? "N/A";
            

            $data = $con->query("
                SELECT id, name, gpa
                FROM users
                WHERE gpa = (
                    SELECT MIN(gpa) FROM `users`
                )
            ")->fetch_assoc();

            $lowestStudentId = $data["id"] ?? "N/A";
            $lowestStudentName = $data["name"] ?? "N/A";
            $lowestStudentGPA = $data["gpa"] ?? "N/A";

            echo("
        <div class=\"dashboard-container\">
            <div class=\"dashboard-header\">
                <h1>Academic Statistics Dashboard</h1>
            </div>

            <div class=\"stats-grid\">
                <div class=\"stat-card\">
                    <div class=\"icon-badge\">👥</div>
                    <h1>Student Stats</h1>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">Total Students:</span>
                        <span class=\"stat-value\">$totalStudent</span>
                    </div>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">Average GPA:</span>
                        <span class=\"stat-value\">$averageGPA</span>
                    </div>
                </div>

                <div class=\"stat-card\">
                    <div class=\"icon-badge\">📚</div>
                    <h1>Course Stats</h1>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">Total Courses:</span>
                        <span class=\"stat-value\">$totalCourse</span>
                    </div>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">Total Credits:</span>
                        <span class=\"stat-value\">$totalCredit</span>
                    </div>
                </div>
            </div>

            <div class=\"gpa-grid\">
                <div class=\"stat-card highlight-card\">
                    <div class=\"icon-badge\">🏆</div>
                    <h1>Highest GPA</h1>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">ID:</span>
                        <span class=\"stat-value gpa-high\">$highestStudentId</span>
                    </div>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">Name:</span>
                        <span class=\"stat-value gpa-high\">$highestStudentName</span>
                    </div>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">GPA:</span>
                        <span class=\"stat-value gpa-high\">$highestStudentGPA</span>
                    </div>
                </div>

                <div class=\"stat-card highlight-card\">
                    <div class=\"icon-badge\">📉</div>
                    <h1>Lowest GPA</h1>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">ID:</span>
                        <span class=\"stat-value gpa-low\">$lowestStudentId</span>
                    </div>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">Name:</span>
                        <span class=\"stat-value gpa-low\">$lowestStudentName</span>
                    </div>
                    <div class=\"stat-item\">
                        <span class=\"stat-label\">GPA:</span>
                        <span class=\"stat-value gpa-low\">$lowestStudentGPA</span>
                    </div>
                </div>
            </div>
        </div>
            ");      
        }
    ?>

    <script src="../assets/scripts/script.js"></script>
</body>
</html>