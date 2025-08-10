<?php
$servername = "localhost:3306";
$username = "root";
$password = "";
$database = "mca202426";

$conn = mysqli_connect($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_GET['id'])) {
    $id = $_GET['id'];


    $delete_query = "DELETE FROM user_detail WHERE id = $id";

    if (mysqli_query($conn, $delete_query)) {
        echo "Record deleted successfully.<br>";
        echo "<a href='admin.php'>Back to User Records</a>";
    } else {
        echo "Error: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "No ID provided.<br>";
}

mysqli_close($conn);
?>
