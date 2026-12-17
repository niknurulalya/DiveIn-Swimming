<?php
require_once("connection.php");

if (isset($_GET['id'])) {
    $student_id = $_GET['id'];

    
    $sql = "SELECT * FROM registration WHERE student_id = '$student_id'";
    $result = mysqli_query($conn, $sql);

    
    if (mysqli_num_rows($result) > 0) {
        $registration = mysqli_fetch_assoc($result);
    } else {
        echo "<p style='color:red; text-align:center;'>No registration found.</p>";
        exit();
    }
} else {
    echo "<p style='color:red; text-align:center;'>Invalid request.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <style>
        
        body, h1, h2, p {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #000;
        }

        
        .form-title {
            text-align: center;
            padding: 20px;
            background-color: #6096B4; 
            color: white;
        }

        
        .form-container {
            width: 45%;
            margin: 20px auto;
            background-color: #ecf0f1;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

       
        .form-container p {
            text-align: justify; 
            color: #000; 
            display: inline-block; 
            width: 50%; 
        }

        
        .form-container h2 {
            color: #000;
            text-align: center; 
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<h1 class="form-title">Thank You for Registering!</h1>

<div class="form-container">
    <h2>Your Registration Details:</h2><br>
    <p><strong>Student ID:</strong> <?php echo htmlspecialchars($registration['student_id']); ?></p>
    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($registration['full_name']); ?></p>
    <p><strong>Email Address:</strong> <?php echo htmlspecialchars($registration['email']); ?></p>
    <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($registration['phone']); ?></p>
    <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($registration['dob']); ?></p>
    <p><strong>Gender:</strong> <?php echo $registration['gender'] === 'M' ? 'Male' : 'Female'; ?></p>
    <p><strong>Age:</strong> <?php echo htmlspecialchars($registration['age']); ?></p>
    <p><strong>Package Selected:</strong> <?php echo htmlspecialchars($registration['package_selected']); ?></p>
    <p><strong>Schedule:</strong> <?php echo htmlspecialchars($registration['schedule']); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($registration['status']); ?></p>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
