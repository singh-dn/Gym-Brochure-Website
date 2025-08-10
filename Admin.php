<?php
// Database connection
$servername = "localhost:3306";
$username = "root";
$password = "";
$database = "mca202426";

$conn = mysqli_connect($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$limit = 5; 
if (isset($_GET['page']) && $_GET['page'] > 0) {
    $page = $_GET['page'];
} else {
    $page = 1;
}

$start_from = ($page - 1) * $limit;


$total_query = "SELECT COUNT(*) FROM user_detail";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_array($total_result);
$total_records = $total_row[0];
$total_pages = ceil($total_records / $limit);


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


if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $insert_query = "INSERT INTO user_detail (name, email, phone, department) VALUES ('$name', '$email', '$phone', '$department')";
    if (mysqli_query($conn, $insert_query)) {
        echo "Student registered successfully.<br>";
    } else {
        echo "Error: " . mysqli_error($conn) . "<br>";
    }
}


$select_query = "SELECT * FROM user_detail LIMIT $start_from, $limit";
$result = mysqli_query($conn, $select_query);


if (mysqli_num_rows($result) > 0) {
    echo "<h2>All User Records</h2>";
    echo "<table style='border: 1px solid black; width: 100%; border-collapse: collapse;'>
            <tr>
                <th style='padding: 8px; border: 1px solid black;'>ID</th>
                <th style='padding: 8px; border: 1px solid black;'>Username</th>
                <th style='padding: 8px; border: 1px solid black;'>Email</th>
                <th style='padding: 8px; border: 1px solid black;'>Password</th>
                <th style='padding: 8px; border: 1px solid black;'>Actions</th>
            </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td style='padding: 8px; border: 1px solid black;'>{$row['id']}</td>
                <td style='padding: 8px; border: 1px solid black;'>{$row['username']}</td>
                <td style='padding: 8px; border: 1px solid black;'>{$row['email']}</td>
                <td style='padding: 8px; border: 1px solid black;'>{$row['password']}</td>
                <td style='padding: 8px; border: 1px solid black;'>
                    <a href='delete.php?id={$row['id']}'>Delete</a>
                </td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.<br>";
}

echo "<div style='margin-top: 20px;'>";
if ($page > 1) {
    echo "<a href='admin.php?page=" . ($page - 1) . "'>Previous</a> | ";
}

for ($i = 1; $i <= $total_pages; $i++) {
    if ($i == $page) {
        echo "<strong>$i</strong> | ";
    } else {
        echo "<a href='admin.php?page=$i'>$i</a> | ";
    }
}

if ($page < $total_pages) {
    echo "<a href='admin.php?page=" . ($page + 1) . "'>Next</a>";
}
echo "</div>";

mysqli_close($conn);
?>
