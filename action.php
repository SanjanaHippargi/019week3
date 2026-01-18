<?php
$server="localhost";
$user="root";
$pass="";
$db="db";

$conn =mysqli_connect($server,$user,$pass,$db);
if ($conn) {


if (isset($_POST['insert'])) {
    $name = $_POST['name'];
    $rollno = $_POST['rollno'];
    $sql = "INSERT INTO students (name, rollno) VALUES ('$name', '$rollno')";
    $conn->query($sql);
    echo "Record inserted successfully.<br>";
}

if (isset($_POST['select'])) {
    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<h2>Students Records</h2>";
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr>
               
                <th>Name</th>
                <th>Rollno</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                  
                    <td>" . $row['name'] . "</td>
                    <td>" . $row['rollno'] . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No records found.";
    }
}
}
?>


