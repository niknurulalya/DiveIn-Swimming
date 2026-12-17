<?php
	session_start();
	require_once('connection.php');

	
	if (!isset($_SESSION['username'])) {
		header("Location: login.php");
		exit();
	}

	$username = $_SESSION['username'];
	$role = $_SESSION['role'];


	$query = "SELECT * FROM signup WHERE username = '$username' AND role = '$role'";
	$result = mysqli_query($conn, $query);


	if (mysqli_num_rows($result) > 0) {
		$user = mysqli_fetch_assoc($result);
	} else {
		echo "No user found.";
		exit();
	}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>

	body, h1, h2, p, a {
		margin: 0;
		padding: 0;
		text-decoration: none;
		color: inherit;
	}

	body {
		font-family: Arial, sans-serif;
		background-color: #f4f7fc;
		color: #333;
		line-height: 1.6;
		padding: 0;
		margin: 0;
	}

	
	.profile-container {
		width: 80%;
		max-width: 800px;
		margin: 40px auto;
		padding: 20px;
		background-color: #fff;
		border-radius: 15px;
		box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
		color: #333;
	}

	
	h1 {
		text-align: center;
		font-size: 2rem;
		color: #4A90E2;
		margin-bottom: 30px;
		font-weight: bold;
	}

	
	.profile-detail {
		margin-bottom: 20px;
		display: flex;
		justify-content: space-between;
		align-items: center;
	}

	.profile-detail label {
		font-weight: bold;
		color: #333;
		display: block;
		width: 35%;
		text-align: right;
		font-size: 1.1rem;
	}

	.profile-detail p {
		font-size: 1.1rem;
		color: #555;
		width: 60%;
	}

	
	.view-registration-button {
		width: 100%;
		padding: 14px;
		border: none;
		border-radius: 5px;
		background-color: #295F98;
		color: white;
		font-size: 16px;
		cursor: pointer;
		transition: background-color 0.3s;
		margin-top: 20px;
		font-weight: bold;
	}


	.view-registration-button {
		background-color: #4A90E2;
	}

	
	@media (max-width: 768px) {
		.profile-container {
			width: 90%;
		}

		.profile-detail {
			flex-direction: column;
			align-items: flex-start;
		}

		.profile-detail label {
			text-align: left;
			width: 100%;
			margin-bottom: 5px;
		}

		.profile-detail p {
			width: 100%;
		}
	}

    </style>
</head>

<body>

<?php include 'header.php'; ?>

 
    <div class="profile-container">
        <h1>Profile</h1><br></br>
        <div class="profile-detail">
            <label>ID:</label>
            <p><?php echo htmlspecialchars($user['id']); ?></p>
        </div>
        <div class="profile-detail">
            <label>Name:</label>
            <p><?php echo htmlspecialchars($user['name']); ?></p>
        </div>
        <div class="profile-detail">
            <label>Email:</label>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
        </div>
        <div class="profile-detail">
            <label>Username:</label>
            <p><?php echo htmlspecialchars($user['username']); ?></p>
        </div>
        <div class="profile-detail">
            <label>Phone:</label>
            <p><?php echo htmlspecialchars($user['phone']); ?></p>
        </div>
        <div class="profile-detail">
            <label>Role:</label>
            <p><?php echo ucfirst($user['role']); ?></p>
        </div>
        
        

<?php include 'footer.php'; ?>

</body>
</html>
