<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab practice</title>
</head>
<body>
    <!-- indert data -->
     <h1>Insert data</h1>
    <div class="card">
        
        <div class="card-holder">
            <button><a href="insert.php">add data</a></button>
        </div>
    </div>
    <br><br>

    <!-- Submit From -->
     <h1>Indert autometic using form</h1>
    <form action="insert_form.php" method="post">
        Name: <input type="text" name="name"><br><br>
        Email: <input type="text" name="email"><br><br>
        Course: <input type="text" name="course"><br><br>
        <input type="submit" value="Submit" name="btn_form">
    </form>


    <!-- Read Data -->
    <h1>Read data</h1>

    <div id="table" class="card">
        <table border="1">
            <thead>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
            </thead>
            <tbody>
                <?php
                    include "connection.php";
                    $sql = "SELECT * FROM information";
                    $result = $conn->query($sql);

                    if($result->rowCount() > 0){
                        while ($row = $result->fetch()){
                            echo "<tr>";
                            echo "<td>" . $row['ID'] . "</td>";
                            echo "<td>" . $row['Name'] . "</td>";
                            echo "<td>" . $row['Email'] . "</td>";
                            echo "<td>" . $row['Course'] . "</td>";
                            echo "</tr>";
                        }
                    }
                    else{}
                ?>
            </tbody>
        </table>
    </div>

    <button onclick="hideShow()">SHOW/HIDE/SHOW</button>

    <!-- Update data -->
    <h1>Update data</h1>

    <div>
        <form action="update.php" method="post">
            ID: <input type="number" name="id"><br><br>
            Name: <input type="text" name="name"><br><br>
            Email: <input type="text" name="email"><br><br>
            Course: <input type="text" name="course"><br><br>
            <input type="submit" value="Submit" name="btn_update">
        </form>
    </div>
        <br><br>

    <!-- deleta data -->
    <h1>Delete Data</h1>
    <div>
        <form action="delete.php" method="post">
            Name: <input type="text" name="name"><br><br>
            <input type="submit" value="Submit" name="btn_delete">
        </form>
    </div>


    <script>
        function hideShow(){
            var table = document.getElementById("table");

            if(table.style.display === "none"){
                table.style.display = "block";
            }
            else{
                table.style.display = "none";
            }
        }
    </script>
</body>
</html>