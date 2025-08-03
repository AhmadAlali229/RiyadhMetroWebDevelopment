<?php
// Database connection details
$host = "localhost";
$dbname = "sabicstationdb"; 
$username = "root";
$password = "";

// Establish connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form values
    $name = $_POST['name'];
    $pass = $_POST['password'];
    $year = $_POST['year'];
    $major = $_POST['major'];
    $age = $_POST['age'];
    $photo = $_FILES['photo'];
    $targetDir = "photosuploaded/";
    $fileName = basename($photo['name']);
    $targetFilePath = $targetDir . $fileName;

    // Move the uploaded file
    if (move_uploaded_file($photo['tmp_name'], $targetFilePath)) {
        // Insert data into database
        $sql = "INSERT INTO users (name, password, yearofstudy, major, age, photo, date) 
                VALUES ('$name', '$pass', $year, '$major', $age, '$fileName', NOW())";

        if ($conn->query($sql) === TRUE) {
            echo "Registration successful!";
			header("Location: join.php?msg=successful");
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Image upload failed.";
    }
}

$conn->close();
?>
