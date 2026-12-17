<?php
session_start();
require_once("connection.php");

if (isset($_POST["smtSubmit"])) {
    
    $status = mysqli_real_escape_string($conn, $_POST["sltStatus"]);
    $borrowID = mysqli_real_escape_string($conn, $_POST["txtBorrowID"]);

    
    $sql = "UPDATE borrow SET status = '$status' WHERE borrowID = '$borrowID'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        
        header("location: borrowTools.php");
        exit;
    } else {
        echo "Failed to update status.";
    }
} else {
    
    if (!isset($_GET["borrowID"])) {
        die("Error: Borrow ID is missing in the URL.");
    }

    
    $borrowID = $_GET["borrowID"];
    
    
    $sql = "SELECT * FROM borrow WHERE borrowID = '$borrowID'";
    $query = mysqli_query($conn, $sql);
    $borrowData = mysqli_fetch_assoc($query);

    
    if (!$borrowData) {
        die("Error: Borrow data not found.");
    }

   
    $studentID = $borrowData["student_id"];  
    $sql2 = "SELECT * FROM registration WHERE student_id = '$studentID'";
    $query2 = mysqli_query($conn, $sql2);
    $studentData = mysqli_fetch_assoc($query2);

   
    $toolsID = $borrowData["toolsID"];
    $sql3 = "SELECT * FROM tools WHERE toolsID = '$toolsID'";
    $query3 = mysqli_query($conn, $sql3);
    $toolsData = mysqli_fetch_assoc($query3);

    
    if (!$studentData || !$toolsData) {
        die("Error: Student or Tool data not found.");
    }
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            background-color: #6096B4;
            padding: 20px;
            color: white;
        }

        table {
            width: 60%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #6096B4;
            color: white;
        }

        td {
            color: #333;
        }

        select {
            padding: 8px;
            width: 200px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        input[type="submit"] {
            padding: 15px 30px;
            background-color: #6096B4;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            width: 200px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        input[type="submit"]:hover {
            background-color: #4a7a94;
        }
    </style>
</head>
<body>
    <?php include 'headeradmin.php'; ?>
    
    <h1>Change for Borrowed Tool</h1>
    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">
        <table>
            <tr>
                <td>Student Name:</td>
                <td><?php echo htmlspecialchars($studentData['full_name']); ?></td>
            </tr>
            <tr>
                <td>Student ID:</td>
                <td><?php echo htmlspecialchars($studentData['student_id']); ?></td>
            </tr>
            <tr>
                <td>Tool Name:</td>
                <td><?php echo htmlspecialchars($toolsData['toolsType']); ?></td>
            </tr>
            <tr>
                <td>Tool ID:</td>
                <td><?php echo htmlspecialchars($toolsData['toolsID']); ?></td>
            </tr>
            <tr>
                <td>Borrow Date:</td>
                <td><?php echo htmlspecialchars($borrowData['borrowDate']); ?></td>
            </tr>
            <tr>
                <td>Status:</td>
                <td>
                    <select name="sltStatus">
                        <option value="borrowed" <?php if ($borrowData['status'] == 'borrowed') echo 'selected'; ?>>Borrowed</option>
                        <option value="returned" <?php if ($borrowData['status'] == 'returned') echo 'selected'; ?>>Returned</option>
                    </select>
                </td>
            </tr>
        </table>
        <input type="hidden" name="txtBorrowID" value="<?php echo $borrowID; ?>">
        <input type="submit" name="smtSubmit" value="Update Status">
    </form>
    <?php include 'footer.php'; ?>
</body>
</html>
<?php
}
?>
