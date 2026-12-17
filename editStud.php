<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Information</title>
    <?php
    require_once("connection.php");
    ?>
    <style>
		 
		h1 {
			background-color: #6096B4;
			color: #fff;
			text-align: center;
			padding: 15px 0;
			margin-bottom: 40px; 
		}

		
		form {
			background-color: #fff;
			padding: 20px;
			border-radius: 8px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
			max-width: 600px;
			margin: 0 auto; 
		}

		
		
		input[type="radio"] {
			margin-right: 10px;
			align-items: center;
		}

		input[type="radio"]:checked + label {
			color: #295F98; 
		}

		label {
			font-size: 1.1rem;
			margin-bottom: 10px;
			display: block;
			color: #295F98;
		}

		
		input[type="text"],
		input[type="email"],
		input[type="tel"] {
			width: 100%;
			padding: 10px;
			margin: 10px 0 15px 0;
			border-radius: 4px;
			border: 1px solid #ddd;
		}

		
		input[type="submit"] {
			background-color: #295F98; 
			color: #fff;
			padding: 10px 20px;
			border: none;
			border-radius: 4px;
			cursor: pointer;
			font-size: 16px;
			transition: background-color 0.3s;
		}

		input[type="submit"]:hover {
			background-color: #1e4a7f; 
		}

		input[type="button"] {
			background-color: #ccc; 
			color: #333;
			padding: 10px 20px;
			border: none;
			border-radius: 4px;
			cursor: pointer;
			font-size: 16px;
			transition: background-color 0.3s;
		}

		input[type="button"]:hover {
			background-color: #999; 
		}

		
		@media screen and (max-width: 600px) {
			form {
				padding: 15px;
				width: 90%;
			}

			input[type="text"],
			input[type="email"],
			input[type="tel"] {
				padding: 8px;
			}

			input[type="submit"],
			input[type="button"] {
				width: 100%;
				padding: 12px;
			}
		}

        
    </style>
</head>
<body>

    <?php
    if (isset($_POST["smtUpdate"])) {
      
        $userID = $_POST["txtUserID"];
        $userName = $_POST["txtUserName"];
        $userEmail = $_POST["txtUserEmail"];
        $userUsername = $_POST["txtUserUsername"];
        $userPhone = $_POST["txtUserPhone"];
        $userRole = $_POST["radRole"];

       
        $sql = "UPDATE signup SET name='$userName', email='$userEmail', username='$userUsername', phone='$userPhone', role='$userRole' WHERE id='$userID'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: displayStud.php");
        } else {
            echo "Failed to update user details";
        }
    } else {
        
        $userID = $_GET["id"];
        $sql = "SELECT * FROM signup WHERE id = '$userID'";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
    ?>
	
	<?php include 'headeradmin.php'; ?>
	<h1>Edit User Information</h1>
	<form name="frmEditUser" method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
		<label for="txtUserID">User ID:</label>
		<input type="text" name="txtUserID" value="<?php echo $data["id"]; ?>" readonly><br>

		<label for="txtUserName">Name:</label>
		<input type="text" name="txtUserName" value="<?php echo $data["name"]; ?>"><br>

		<label for="txtUserEmail">Email:</label>
		<input type="email" name="txtUserEmail" value="<?php echo $data["email"]; ?>"><br>

		<label for="txtUserUsername">Username:</label>
		<input type="text" name="txtUserUsername" value="<?php echo $data["username"]; ?>"><br>

		<label for="txtUserPhone">Phone:</label>
		<input type="tel" name="txtUserPhone" value="<?php echo $data["phone"]; ?>"><br>

		<label>Role:</label>
		<div class="role-container">
			<input type="radio" name="radRole" value="student" <?php if ($data["role"] == "student") echo "checked"; ?>> 
			<label for="student">Student</label>

			
		</div>

		<input type="submit" name="smtUpdate" value="Update">
		<input type="button" onclick="history.back()" value="Cancel"><br></br>	
	</form>

    <?php
    }
    ?>
	   <?php include 'footer.php'; ?>
</body>
</html>
