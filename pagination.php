
<?php
$servername = "localhost:3306";
$username = "root";
$password = "";
$database = "mca202426";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Register new student
    if (isset($_POST['register'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $department = $_POST['department'];

        $insert_query = "INSERT INTO student (name, email, phone, department) 
                         VALUES ('$name', '$email', '$phone', '$department')";
        if (mysqli_query($conn, $insert_query)) {
            echo "Record added successfully!<br>";
        } else {
            echo "Error adding record: " . mysqli_error($conn);
        }
    }

    // Delete record
    if (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $delete_query = "DELETE FROM student WHERE id = $id";
        if (mysqli_query($conn, $delete_query)) {
            echo "Record deleted successfully!<br>";
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    }

    // Edit record 
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $select_query = "SELECT * FROM student WHERE id = $id";
        $result = mysqli_query($conn, $select_query);
        $student = mysqli_fetch_assoc($result);

        echo "<h2>Edit Student Record</h2>
              <form method='POST' action=''>
                  <input type='hidden' name='id' value='{$student['id']}'>
                  <label>Name: </label><input type='text' name='name' value='{$student['name']}' required><br><br>
                  <label>Email: </label><input type='email' name='email' value='{$student['email']}' required><br><br>
                  <label>Phone: </label><input type='number' name='phone' value='{$student['phone']}' required><br><br>
                  <label>Department: </label><input type='text' name='department' value='{$student['department']}' required><br><br>
                  <button type='submit' name='update'>Update</button>
              </form>";
    }

    // Update record
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $department = $_POST['department'];

        $update_query = "UPDATE student SET name = '$name', email = '$email', phone = '$phone', department = '$department' WHERE id = $id";
        if (mysqli_query($conn, $update_query)) {
            echo "Record updated successfully!<br>";
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration and Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-5">
    <h2>Register a New Student</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label for="name" class="form-label">Name:</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone:</label>
            <input type="number" class="form-control" id="phone" name="phone" required>
        </div>
        <div class="mb-3">
            <label for="department" class="form-label">Department:</label>
            <input type="text" class="form-control" id="department" name="department" required>
        </div>
        <button type="submit" class="btn btn-primary" name="register">Register</button>
    </form>

    <hr class="my-4">

    <h2>Show All Records</h2>
    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#recordsModal">Show Records</button>

    
    <div class="modal fade" id="recordsModal" tabindex="-1" aria-labelledby="recordsModalLabel" aria-hidden="true">
        <div class="modal-dialog bg-light modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="recordsModalLabel">Student Records</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php
                    $select_query = "SELECT * FROM student";
                    $result = mysqli_query($conn, $select_query);

                    if (mysqli_num_rows($result) > 0) {
                        // echo "<table class='table table-striped'>
                        //         <thead>
                        //             <tr>
                        //                 <th>ID</th>
                        //                 <th>Name</th>
                        //                 <th>Email</th>
                        //                 <th>Phone</th>
                        //                 <th>Department</th>
                        //                 <th>Actions</th>
                        //             </tr>
                        //         </thead>
                        //         <tbody>";
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['phone']}</td>
                                    <td>{$row['department']}</td>
                                    <td>
                                        <form method='POST' action='' class='d-inline'>
                                            <input type='hidden' name='id' value='{$row['id']}'>
                                            <button type='submit' name='delete' class='btn btn-danger btn-sm'>Delete</button>
                                            <button type='submit' name='edit' class='btn btn-warning btn-sm'>Edit</button>
                                        </form>
                                    </td>
                                  </tr>";
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "No records found.";
                    }
                    ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
51_devsingh.php
Displaying 51_devsingh.php.