<?php
$servername = "localhost:3306";
$username = "root";
$password = "";
$database = "mca202426";


$conn = mysqli_connect($servername, $username, $password, $database);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$create_db_table = "CREATE TABLE IF NOT EXISTS student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(25),
    email VARCHAR(30),
    phone INT,
    department VARCHAR(40)
)";

if (mysqli_query($conn, $create_db_table)) {
    echo "Table created successfully.<br>";
}

$successMessage = "";
$errorMessage = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $conn->$_POST['username'];
    $email = $conn->$_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO user_detail (username, email, password) VALUES ('$user', '$email', '$pass')";

    if ($conn->query($sql) === TRUE) {
        $successMessage = "Registration successful!";
        // echo "<div class='alert alert-success text-center'>$successMessage</div>";
        // Redirect after 2 seconds
        echo "<script>
            setTimeout(function() {
                window.location.href = '/Web tech project/index.php';
            }, 2000);
        </script>";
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
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('Images/wp11235083.webp');
            /* background: linear-gradient(135deg, #74ebd5, #acb6e5); */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }
        .form-container h2 {
            font-weight: bold;
            color: #4c4c6d;
        }
        .form-container .btn-primary {
            /* background: linear-gradient(135deg, #4c4c6d, #6f86d6); */
            border: none;
        }
        .form-container .btn-primary:hover {
            /* background: linear-gradient(135deg, #6f86d6, #4c4c6d); */
        }
        .alert {
            border-radius: 10px;
        }
        .form-label {
            font-weight: bold;
            color: #4c4c6d;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2 class="text-center">Register Here</h2>

        <?php if (isset($successMessage) && $successMessage): ?>
            <div class="alert alert-success text-center"><?= $successMessage; ?></div>
        <?php endif; ?>
        <?php if (isset($errorMessage) && $errorMessage): ?>
            <div class="alert alert-danger text-center"><?= $errorMessage; ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="mt-4">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Create a strong password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign Up</button>
        </form>
    </div>
    <script>
    const form = document.getElementById('21.php');

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        successMessage.style.display = 'block';

        setTimeout(function() {
            window.location.href = "/Web tech project\index.php"; 
        }, 2000);
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</body>
</html>

