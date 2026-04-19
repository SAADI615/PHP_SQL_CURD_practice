<?php
    include "connection.php";

    try{
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["btn_delete"])){

                $name = $_POST['name'];

                $sql = "DELETE FROM student.information WHERE name='$name'";

                $conn->exec($sql);

                echo "From data deleted". "<br>";
            }
        }
    } catch(PODException $e){
        echo "data delete failed" . $e->getMessage() . "<br>";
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
    <button><a href="index.php">Back to main page</a></button>
</body>
</html>