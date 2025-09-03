<?php
$host = "localhost";   // database host
$user = "root";        // database username
$pass = "";            // database password
$db   = "portfolio_db"; // database name

// connect to database
$conn = new mysqli($host, $user, $pass, $db);

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// get form data safely
$full_name = $conn->real_escape_string($_POST['full_name']);
$email     = $conn->real_escape_string($_POST['email']);
$mobile    = $conn->real_escape_string($_POST['mobile']);
$subject   = $conn->real_escape_string($_POST['subject']);
$message   = $conn->real_escape_string($_POST['message']);

// insert into DB
$sql = "INSERT INTO contact_messages (full_name, email, mobile, subject, message) 
        VALUES ('$full_name', '$email', '$mobile', '$subject', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Thank you, your message has been sent successfully!</h2>";
    echo "<a href='index2.html'>Back to Home</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
