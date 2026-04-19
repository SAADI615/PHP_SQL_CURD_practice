<?php
    include "connection.php";

    try{
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["btn_update"])){

                $id = $_POST['id'];
                $name = $_POST['name'];
                $email = $_POST['email'];
                $course = $_POST['course'];

                $sql = "UPDATE student.information SET name='$name', email='$email'
                , course='$course'  WHERE id='$id'";

                $conn->exec($sql);

                echo "From data updated". "<br>";
            }
        }
    } catch(PODException $e){
        echo "Table Update failed" . $e->getMessage() . "<br>";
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
        <button><a href="index.php">Back to main page</a></button>
    </div>
</body>
</html>