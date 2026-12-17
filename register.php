<?php
require_once("connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  
    $student_id = $_POST['txtStudentID'] ?? '';
    $full_name = $_POST['txtName'] ?? '';
    $email = $_POST['txtEmail'] ?? '';
    $phone = $_POST['txtPhone'] ?? '';
    $dob = $_POST['txtDOB'] ?? '';
    $gender = $_POST['radGender'] ?? '';
    $age = $_POST['txtAge'] ?? '';
    $package_selected = $_POST['txtPackage'] ?? '';
    $schedule = implode(", ", $_POST['txtSchedule'] ?? []);
    $additional_notes = $_POST['txtAdditionalNotes'] ?? '';

   
    $sql = "INSERT INTO registration (student_id, full_name, email, phone, dob, gender, age, package_selected, schedule, additional_notes, status)
        VALUES ('$student_id', '$full_name', '$email', '$phone', '$dob', '$gender', '$age', '$package_selected', '$schedule', '$additional_notes', 'Active')";

  
    if (mysqli_query($conn, $sql)) {
        header("Location: registered.php?id=$student_id"); 
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swimming Class Registration</title>
    <style>
       
        body, h1, h2, p, a {
            margin: 0;
            padding: 0;
            text-decoration: none;
            color: inherit;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #add8e6;
            color: #fff;
            line-height: 1.6;
        }

      
        .form-title {
            text-align: center;
            font-size: 2.5rem;
            margin-top: 20px;
            color: #ffc107;
        }

        fieldset {
            margin-bottom: 20px;
            padding: 15px;
            border: 2px solid #004a8d;
            border-radius: 8px;
        }

        legend {
            font-size: 1.5rem;
            font-weight: bold;
            color: #004a8d;
        }

        label {
            color: #004a8d;
            font-size: 1.1rem;
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }

        input[type="text"], input[type="number"], input[type="email"], input[type="date"], select, textarea {
            padding: 10px;
            margin-bottom: 10px;
            width: 100%;
            max-width: 300px;
            border-radius: 5px;
            border: 1px solid #004a8d;
        }

        .checkbox-group label {
            display: inline;
            width: auto;
            margin-left: 5px;
        }

        .btn {
            padding: 10px 20px;
            background-color: #004a8d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #ffc107;
        }

        .form-container {
            width: 50%;
            margin: 0 auto;
            background-color: #f4f4f4;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        .success-message {
            display: none;
            text-align: center;
            color: #28a745;
            font-weight: bold;
            font-size: 1.5rem;
            margin-top: 20px;
        }
    </style>
     <script type="text/javascript">
        function validate() {
            var name = document.getElementById("txtName").value.trim();
            var email = document.getElementById("txtEmail").value.trim();
            var phone = document.getElementById("txtPhone").value.trim();
            var age = document.getElementById("txtAge").value.trim();
            var dob = document.getElementById("txtDOB").value.trim();

            if (!name) {
                alert("Please insert your name (required).");
                document.getElementById("txtName").focus();
                return false;
            }

            if (!email || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) {
                alert("Please insert a valid email address.");
                document.getElementById("txtEmail").focus();
                return false;
            }

            if (phone && !/^\d+$/.test(phone)) {
                alert("Phone number should contain only numbers.");
                document.getElementById("txtPhone").focus();
                return false;
            }

            if (!age || isNaN(age) || age <= 0) {
                alert("Please insert a valid age.");
                document.getElementById("txtAge").focus();
                return false;
            }

            if (!dob) {
                alert("Please insert your date of birth.");
                document.getElementById("txtDOB").focus();
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
<?php include 'header.php'; ?>

<h1 class="form-title">Register for Your Swimming Class</h1>

<div class="form-container">
    <form name="frm1" method="POST" onsubmit="return validate()">
        <fieldset>
            <legend>Personal Information</legend>
			
			<label for="txtStudentID">Student ID:</label>
			<input type="text" id="txtStudentID" name="txtStudentID" required><br><br>
			
            <label for="txtName">Full Name:</label>
            <input type="text" id="txtName" name="txtName" required><br><br>

            <label for="txtEmail">Email Address:</label>
            <input type="email" id="txtEmail" name="txtEmail" required><br><br>

            <label for="txtPhone">Phone Number:</label>
            <input type="text" id="txtPhone" name="txtPhone"><br><br>

            <label for="txtDOB">Date of Birth:</label>
            <input type="date" id="txtDOB" name="txtDOB" required><br><br>

            <label>Gender:</label>
            <input type="radio" id="male" name="radGender" value="M" checked><label for="male"> Male</label>
            <input type="radio" id="female" name="radGender" value="F"><label for="female"> Female</label><br><br>

            <label for="txtAge">Age:</label>
            <input type="number" id="txtAge" name="txtAge" required><br><br>
        </fieldset>

        <!-- Class Details -->
        <fieldset>
            <legend>Class Details</legend>
            <label for="txtPackage">Select Package:</label>
            <select id="txtPackage" name="txtPackage">
                <option value="Beginner">Beginner Package</option>
                <option value="Intermediate">Intermediate Package</option>
                <option value="Advanced">Advanced Package</option>
            </select><br><br>

            <label for="txtSchedule">Schedule:</label><br>
            <div class="checkbox-group">
                <input type="checkbox" id="morning" name="txtSchedule[]" value="Morning"><label for="morning"> Morning (9 AM - 11 AM)</label><br>
                <input type="checkbox" id="afternoon" name="txtSchedule[]" value="Afternoon"><label for="afternoon"> Afternoon (2 PM - 4 PM)</label><br>
                <input type="checkbox" id="evening" name="txtSchedule[]" value="Evening"><label for="evening"> Evening (6 PM - 8 PM)</label><br>
            </div><br>
            
            <label for="txtAdditionalNotes">Additional Notes:</label><br>
            <textarea id="txtAdditionalNotes" name="txtAdditionalNotes" rows="4" cols="50" placeholder="Any specific requirements or notes?"></textarea><br><br>
        </fieldset>

        <input type="submit" value="Register Now" class="btn">
        <input type="reset" value="Clear Form" class="btn">
    </form>
</div>

<?php include 'footer.php'; ?>
</body>
</html>