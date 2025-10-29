<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    </head>
    <body>
    <?php
    $host="localhost"; $username="root"; $password="";

    $conn = new mysqli($host, $username, $password);

    if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error."!"); }
    echo "Connected successfully!<br>";

    $conn->set_charset('utf8');

    $first_name =  mysqli_real_escape_string($conn, $_REQUEST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_REQUEST['last_name']);
    $years_of_experience = mysqli_real_escape_string($conn, $_REQUEST['years_of_experience']);
    $salary = mysqli_real_escape_string($conn, $_REQUEST['salary']);

    $sql = "CREATE DATABASE IF NOT EXISTS Company COLLATE utf8_general_ci";
    if ($conn->query($sql) === TRUE) { echo "Database created successfully!<br>"; }
    else { die("Error creating database: " . $conn->error); }


    $sql = "USE Company";
    if ($conn->query($sql) === TRUE) {echo "Database selected successfully!<br>"; } 
    else { die("Error selecting database: " . $conn->error."!"); }


    $sql = "CREATE TABLE IF NOT EXISTS Employee (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(30) NOT NULL,
    last_name VARCHAR(30) NOT NULL,
    years_of_experience INT NOT NULL,
    salary FLOAT";

    if ($conn->query($sql) === TRUE) { echo "Table Employee created successfully!<br>"; } 
    else { die("Error creating table: " . $conn->error."!"); }


    $sql = "INSERT INTO Employee (first_name, last_name, years_of_experience, salary) VALUES 
    ('$first_name', '$last_name', '$years_of_experience','$salary')";

    if(mysqli_query($conn, $sql)){
        echo "Records added successfully.";
    } else{
        echo "ERROR: Could not insert into table $sql. " . mysqli_error($conn);
    }

    //All entries
    echo "<br>Всички записи: <br>";
    $sql = "SELECT * FROM Employee";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
    
    while($row = $result->fetch_assoc()) {
        echo $row["first_name"]." ".$row["last_name"]." - ".$row["years_of_experience"]." години стаж, ". $row["salary"]." заплата <br>";
    }
    } else { echo "No results...<br>"; }


    //More than 20 years of experience
    echo "<br>Работници с трудов стаж по голям от 20 години: <br>";
    $sql = "SELECT * FROM Employee WHERE years_of_experience > 20 ";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
    
    while($row = $result->fetch_assoc()) {
        echo $row["first_name"]." ".$row["last_name"]." - ".$row["years_of_experience"].", ". $row["salary"]." <br>";
    }
    } else { echo "No results...<br>"; }


    //Salary more than 2000 leva
    echo "<br>Работници със заплата повече от 2000 лева: <br>";
    $sql = "SELECT * FROM Employee WHERE salary > 2000 "; 
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
    
        while($row = $result->fetch_assoc()) {
        echo $row["first_name"]." ".$row["last_name"]." - ".$row["years_of_experience"].", ". $row["salary"]." <br>";
    }
    } else { echo "No results...<br>"; }

    $conn->close(); 
    ?>
    </body>
</html>