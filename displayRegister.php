<?php
require_once("connection.php");
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swimming Class Registration Details</title>

    <style>
        h1 {
            text-align: center;
            padding: 20px;
            background-color: #6096B4;
            color: white;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #6096B4; 
            color: black;
        }

        td {
            color: black;
        }

        td a {
            text-decoration: none;
            color: #6096B4;
            padding: 5px 10px;
            border-radius: 3px;
            background-color: #f1f1f1;
        }

        td a:hover {
            background-color: #ddd;
        }

        select {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
            width: 220px;
        }

        input[type="submit"] {
            padding: 8px 16px;
            border: none;
            background-color: #6096B4;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #4a7a94;
        }
    </style>
</head>
<body>

<?php include 'headeradmin.php'; ?>

<h1>Swimming Class Registration Details</h1>


<form method="POST" action="">
    <table>
        <tr>
            <td>Status:</td>
            <td>
                <select name="status">
                    <option value="">-- Select Status --</option>
                    <option value="Active" <?php echo (isset($_POST['status']) && $_POST['status'] == "Active") ? "selected" : ""; ?>>Active</option>
                    <option value="Inactive" <?php echo (isset($_POST['status']) && $_POST['status'] == "Inactive") ? "selected" : ""; ?>>Inactive</option>
                    <option value="Completed" <?php echo (isset($_POST['status']) && $_POST['status'] == "Completed") ? "selected" : ""; ?>>Completed</option>
                    <option value="Cancelled" <?php echo (isset($_POST['status']) && $_POST['status'] == "Cancelled") ? "selected" : ""; ?>>Cancelled</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2"><input type="submit" value="Search" name="smtSearch"></td>
        </tr>
    </table>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Date of Birth</th>
        <th>Gender</th>
        <th>Age</th>
        <th>Package Selected</th>
        <th>Schedule</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

<?php
$sql = "SELECT * FROM registration";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['smtSearch'])) {
    $status = mysqli_real_escape_string($conn, $_POST['status']); // Sanitization
    
    if (!empty($status)) {
        $sql = "SELECT * FROM registration WHERE status = '$status'";
    }
}

$query = mysqli_query($conn, $sql);

if (mysqli_num_rows($query) > 0) {
    while ($data = mysqli_fetch_assoc($query)) {
        ?>
            <td><?php echo htmlspecialchars($data['student_id']); ?></td>
            <td><?php echo htmlspecialchars($data['full_name']); ?></td>
            <td><?php echo htmlspecialchars($data['email']); ?></td>
            <td><?php echo htmlspecialchars($data['phone']); ?></td>
            <td><?php echo htmlspecialchars($data['dob']); ?></td>
            <td><?php echo htmlspecialchars($data['gender']); ?></td>
            <td><?php echo htmlspecialchars($data['age']); ?></td>
            <td><?php echo htmlspecialchars($data['package_selected']); ?></td>
            <td><?php echo htmlspecialchars($data['schedule']); ?></td>
            <td><?php echo htmlspecialchars($data['status']); ?></td>
            <td>
                <a href="changeStatus.php?id=<?php echo urlencode($data['student_id']); ?>">EDIT</a>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='11'>No records found.</td></tr>";
}
?>
</table>

<?php include 'footer.php'; ?>

</body>
</html>
