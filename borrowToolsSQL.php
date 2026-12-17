<?php
require_once("connection.php");

$toolsID = mysqli_real_escape_string($conn, $_POST["txtToolsID"]);
$student_id = mysqli_real_escape_string($conn, $_POST["txtStudentID"]);
$date = date("Y-m-d");
$status = "Borrowing";

// check student_id dgn toolsID ada ke tk dlm database
$checkStudent = mysqli_query($conn, "SELECT * FROM registration WHERE student_id = '$student_id'");
$checkTool = mysqli_query($conn, "SELECT * FROM tools WHERE toolsID = '$toolsID'");

if (mysqli_num_rows($checkStudent) == 0) {
    die("Error: Student ID does not exist.");
}

if (mysqli_num_rows($checkTool) == 0) {
    die("Error: Tool does not exist.");
}

// Masukkan data dlm table borrow (
$sql = "INSERT INTO borrow (student_id, toolsID, borrowDate, status) VALUES ('$student_id', '$toolsID', '$date', '$status')";

if (mysqli_query($conn, $sql)) {
    header("Location: borrowTools.php");
    exit();
} else {
    echo "Failed to add borrow record: " . mysqli_error($conn);
}
?>
