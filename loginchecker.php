<?php
// Database connection settings
$host = "localhost";
$dbname = "sabicstationdb";
$username = "root";
$password = ""; 

// Create a connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check login inputs
    $sql = "SELECT * FROM users WHERE name = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // User exists
        echo "<script>alert('Sign-in successful!');</script>";

        // Fetch and display all registered users
        $allUsersSql = "SELECT * FROM users";
        $allUsersResult = $conn->query($allUsersSql);

        echo "<h2>Registered Users:</h2>";
        echo "<ul style = 'list-style-type: none; padding: 0; margin: 20px; background-color: #f8f9fa; border: 2px solid #007BFF; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1)'>";
        while ($user = $allUsersResult->fetch_assoc()) {
            echo "<li style = 'padding: 15px; border-bottom: 1px solid #007BFF; transition: background-color 0.3s; position: relative;'>" . htmlspecialchars($user['name']) . " - " . htmlspecialchars($user['age']) . " - " . htmlspecialchars($user['major']) . " - " . htmlspecialchars($user['yearofstudy'])."</li>";
        }
        echo "</ul>";
    } else {
        // User does not exist
        echo "<script>alert('Invalid username or password. Please try again.'); window.location.href='signin.php';</script>";
    }
}

// Close connection
$conn->close();
?>
