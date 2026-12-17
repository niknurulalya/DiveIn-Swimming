<?php
require_once("connection.php");

if (isset($_POST['userID'])) {
    $userID = $_POST['userID'];

    $sql = "DELETE FROM signup WHERE id = '$userID'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        
        header("Location: displayStud.php");
    } else {
        echo "Failed to delete user.";
    }
}
?>
