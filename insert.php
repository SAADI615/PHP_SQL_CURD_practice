<?php
include "connection.php";

try {
    $name = "Dia";
    $email = "sadia@gmail.com";
    $course = "CSE";

    $sql = "INSERT INTO student.information (name, email, course) 
            VALUES ('$name', '$email', '$course')";
    
    $conn->exec($sql);
    echo "Data inserted successfully<br>";

} catch (PDOException $e) {
    echo "Insertion failed: " . $e->getMessage() . "<br>";
}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <div class="card">
            <div class="card-holder">
                <button><a href="index.php">back to index</a></button>
            </div>
        </div>
    </body>
</html>