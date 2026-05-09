<?php
    function getDBConnection(){
        static $con = null;

        if($con == null){
            $con = new mysqli(
                hostname: "localhost",
                username: "root",
                password: null,
                database: "gpa_lab"
            );

            if($con->connect_error){
                echo "DB Connection Error";
            }
        }

        return $con;
    }

    function getDataFromDB($table, $targetColumn, $value){
        $con = getDBConnection();

        $result = $con->query("
            SELECT * FROM $table
            WHERE $targetColumn = '$value'
        ");

        return $result->fetch_assoc();
    }

    function updateDataInDB($table, $setColumn, $setValue, $whereColumn, $whereValue){
        $con = getDBConnection();
        $con->query("
            UPDATE $table
            SET $setColumn = '$setValue'
            WHERE $whereColumn = '$whereValue'
        ");
    }

    function isDataExistInDB($table, $targetColumn, $value){
        $data = getDataFromDB($table, $targetColumn, $value);

        return isset($data);
    }

    function calculateUserGPA($userId){
        $con = getDBConnection();

        $weights = [
            "A" => 4,
            "A-" => 3.67,
            "B+" => 3.33,
            "B" => 3,
            "B-" => 2.5,
            "C" => 2,
            "D" => 1,
            "E" => 0,
            "F" => 0,
        ];

        $data = $con->query(
            "
            SELECT e.grade, c.credit 
            FROM `enrollments` AS e
            JOIN courses AS c ON c.id = e.course_id
            WHERE e.user_id = $userId
            ORDER BY c.code ASC"
        );

        $totalCredit = $con->query(
            "
            SELECT SUM(c.credit) AS totalCredit
            FROM `enrollments` AS e
            JOIN courses AS c ON c.id = e.course_id
            WHERE e.user_id = $userId
            ORDER BY c.code ASC"
        )->fetch_assoc()["totalCredit"];

        $total = 0;

        while($row = $data->fetch_assoc()){
            $total += $weights[$row["grade"]] * $row["credit"];
        }

        if($total != 0){
            $gpa = round($total / $totalCredit, 2);

            updateDataInDB("users", "gpa", $gpa, "id", $userId);
        } else{
            $con->query("
                UPDATE users
                SET gpa = NULL
                WHERE id = '$userId'
            ");
        }

    }
?>