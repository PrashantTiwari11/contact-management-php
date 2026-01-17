<?php
include 'db.php';

$name = $_POST['user_name'];
$email = $_POST['user_email'];

$sql = "INSERT INTO contacts (name, email) VALUES ('$name', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "Contact saved successfully! <a href='index.html'>Go Back</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>