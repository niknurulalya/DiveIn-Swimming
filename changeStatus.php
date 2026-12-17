<?php
session_start();
require_once("connection.php");

if (isset($_POST["smtSubmit"])) {
    
    $status = $_POST["sltStatus"];
    $studentID = $_POST["txtStudentID"];

    
    $sql = "UPDATE registration SET status = '$status' WHERE student_id = '$studentID'";
    $query = mysqli_query($conn, $sql);
    
    if ($query) {
        
        header("location: displayRegister.php");
    } else {
        echo "Failed to update status.";
    }
} else {
    
    $studentID = $_GET["id"];
    
    $sql = "SELECT * FROM registration WHERE student_id = '$studentID'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($query);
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
                padding: 10px 20px;
                background-color: #6096B4;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                margin-top: 10px;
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
	
        <h1>Change Status for Student: <?php echo htmlspecialchars($data['full_name']); ?></h1>
        <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">
            <table>
                <tr>
                    <td>Student ID:</td>
                    <td><?php echo htmlspecialchars($data['student_id']); ?></td>
                </tr>
                <tr>
                    <td>Full Name:</td>
                    <td><?php echo htmlspecialchars($data['full_name']); ?></td>
                </tr>
                <tr>
                    <td>Email:</td>
                    <td><?php echo htmlspecialchars($data['email']); ?></td>
                </tr>
                <tr>
                    <td>Phone:</td>
                    <td><?php echo htmlspecialchars($data['phone']); ?></td>
                </tr>
                <tr>
                    <td>Date of Birth:</td>
                    <td><?php echo htmlspecialchars($data['dob']); ?></td>
                </tr>
                <tr>
                    <td>Gender:</td>
                    <td><?php echo htmlspecialchars($data['gender']); ?></td>
                </tr>
                <tr>
                    <td>Age:</td>
                    <td><?php echo htmlspecialchars($data['age']); ?></td>
                </tr>
                <tr>
                    <td>Package Selected:</td>
                    <td><?php echo htmlspecialchars($data['package_selected']); ?></td>
                </tr>
                <tr>
                    <td>Schedule:</td>
                    <td><?php echo htmlspecialchars($data['schedule']); ?></td>
                </tr>
                <tr>
                    <td>Status:</td>
                    <td>
                        <select name="sltStatus">
                            <option value="active" <?php if ($data['status'] == 'active') echo 'selected'; ?>>Active</option>
                            <option value="inactive" <?php if ($data['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>
                            <option value="completed" <?php if ($data['status'] == 'completed') echo 'selected'; ?>>Completed</option>
                            <option value="cancelled" <?php if ($data['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>
                    </td>
                </tr>
            </table>
            <input type="hidden" name="txtStudentID" value="<?php echo $data['student_id']; ?>">
            <input type="submit" name="smtSubmit" value="Update Status"><br></br>
        </form>
		<?php include 'footer.php'; ?>
		
    </body>
    </html>
<?php
}
?>
