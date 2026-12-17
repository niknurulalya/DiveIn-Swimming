<!DOCTYPE HTML> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User Information</title>
    <?php
    require_once("connection.php");
    ?>
    <style>
	
	h1 {
		background-color: #6096B4; 
		color: #fff;
		text-align: center;
		padding: 15px 0;
		margin-bottom: 20px;
	}


	table {
		width: 100%;
		max-width: 600px;
		margin: 0 auto;
		border-collapse: collapse;
		background-color: #fff;
		box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
	}

	
	td {
		padding: 12px;
		border: 1px solid #ddd;
		text-align: left;
		color: #000; 
	}

	td input[type="text"] {
		padding: 8px;
		width: 100%;
		border: 1px solid #ddd;
		border-radius: 4px;
	}

	
	input[type="submit"],
	input[type="button"] {
		background-color: #295F98; 
		color: #fff;
		padding: 10px 20px;
		border: none;
		border-radius: 4px;
		cursor: pointer;
		font-size: 16px;
		transition: background-color 0.3s;
	}

	input[type="submit"]:hover,
	input[type="button"]:hover {
		background-color: #1e4a7f; 
	}

	input[type="button"] {
		background-color: #888;
	}

	input[type="button"]:hover {
		background-color: #666; 
	}

	
	@media screen and (max-width: 600px) {
		table {
			width: 100%;
		}
		td {
			padding: 10px;
		}
	}

    </style>
</head>
<body>

 <?php include 'headeradmin.php'; ?>
    <h1>USER INFORMATION</h1>
    <?php
    
    $userID = $_GET["id"];
    $sql = "SELECT * FROM signup WHERE id = '$userID'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($query);
    ?>
	<br>
    <table>
        <form name="frmDeleteUser" method="POST" action="deleteStudSQL.php">
		 <tr>
                <td>USER ID:</td>
                <td><?php echo $data['id']; ?></td>
            </tr>
            <tr>
                <td>NAME:</td>
                <td><?php echo $data['name']; ?></td>
            </tr>
           
            <tr>
                <td>EMAIL:</td>
                <td><?php echo $data['email']; ?></td>
            </tr>
            <tr>
                <td>USERNAME:</td>
                <td><?php echo $data['username']; ?></td>
            </tr>
            <tr>
                <td>PHONE:</td>
                <td><?php echo $data['phone']; ?></td>
            </tr>
            <tr>
                <td>ROLE:</td>
                <td><?php echo $data['role']; ?></td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="hidden" name="userID" value="<?php echo $data['id']; ?>">
                    <input type="submit" value="CONFIRM DELETE">
                    <input type="button" onclick="history.back()" value="CANCEL">
                </td>
            </tr>
        </form>
    </table>
	
	<?php include 'footer.php'; ?>
</body>
</html>
