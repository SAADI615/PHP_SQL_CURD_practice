<!-- Insert form to database -->

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "connection.php";

try {

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = $_POST['name'];
            $email = $_POST['email'];
            $course = $_POST['course'];

            $sql = "INSERT INTO student.information (name, email, course) 
                    VALUES ('$name', '$email', '$course')";

            $conn->exec($sql);

            echo "Form data inserted!<br>";

    }

} catch (PDOException $e) {
    echo "Form Insertion failed: " . $e->getMessage() . "<br>";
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
    <button><a href="index.php">beck</a></button>
</body>
</html>