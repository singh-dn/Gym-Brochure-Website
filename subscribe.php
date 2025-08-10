<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "mca202426";


$conn = new mysqli($servername, $username, $password, $database);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$successMessage = "";
$errorMessage = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['waitlist']);


    $sql = "INSERT INTO waitlist (email) VALUES ('$email')";

    if ($conn->query($sql) === TRUE) {
        $successMessage = "You have been added to the waitlist!";
    } else {
        $errorMessage = "Error: " . $conn->error;
    }
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waitlist Subscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Waitlist Subscription</h2>

        <?php if ($successMessage): ?>
            <div class="alert alert-success text-center"><?= $successMessage; ?></div>
        <?php endif; ?>
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger text-center"><?= $errorMessage; ?></div>
        <?php endif; ?>

        <a href="/Web tech project\index.php" class="btn btn-primary mt-4">Go Back</a>
    </div>
</body>
</html>
