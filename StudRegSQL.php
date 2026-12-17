<?php
require_once('connection.php'); 


if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    
    $query = "INSERT INTO signup (id, name, email, username, password, phone, role) 
              VALUES ('$id', '$name', '$email', '$username', '$password', '$phone', '$role')";

    if (mysqli_query($conn, $query)) {
        echo "Registration successfully";
       
        header("Location: login.php");
        exit();
    } else {
        echo "Failed to register student: " . mysqli_error($conn);
    }
}
?>
