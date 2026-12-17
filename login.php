<?php
session_start();
require_once('connection.php'); 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    
    if ($role == 'student') {
        // Query untuk student login 
        $query = "SELECT * FROM signup WHERE username = '$username' AND password = '$password' AND role = 'student'";
    } elseif ($role == 'admin') {
        // First check if the user exists in the admin table
        $query = "SELECT * FROM admin WHERE adminUsername = '$username' AND adminPassword = '$password'";
        $result = mysqli_query($conn, $query);

        
        if (mysqli_num_rows($result) == 0) {
            $query = "SELECT * FROM signup WHERE username = '$username' AND password = '$password' AND role = 'admin'";
        }
    }

   
    $result = mysqli_query($conn, $query);

    //Nak Check if user exists
    if (mysqli_num_rows($result) > 0) {
        
        $user = mysqli_fetch_assoc($result);  
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        
        if ($role == 'student') {
            header("Location: home.php");  
        } elseif ($role == 'admin') {
            header("Location: homeadmin.php");  
        }
        exit();
    } else {
        $error = "Invalid username, password, or role.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
       
        body, h1, h2, p, a {
            margin: 0;
            padding: 0;
            text-decoration: none;
            color: inherit;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            flex-direction: column;
            min-height: 90vh; 
        }

       
        header {
            background-color: #295F98;
            color: #fff;
            padding: 1rem 0;
            text-align: center;
        }

        header .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        header .logo img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

       
        main {
            flex: 1; 
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .role-container {
            margin-bottom: 15px;
        }

        .role-options {
            display: flex;
            justify-content: space-between;
        }

        .role-options div {
            display: flex;
            align-items: center;
        }

        .role-options label {
            margin-left: 5px;
            font-weight: normal;
            color: #555;
        }

        
        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: #295F98; 
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #ff8f00; 
        }

        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }

        .create-account {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            font-size: 14px;
            text-decoration: none;
            font-weight: bold;
        }

        .create-account:hover {
            text-decoration: underline;
        }

      
		.footer {
			background: #6096B4; 
			padding: 1rem 0;  
			text-align: center;
			position: fixed; 
			left: 0;
			bottom: 0;
			width: 100%; 
			z-index: 1000; 
		}

		.footer p {
			margin-bottom: 0;  
			color: white; 
			font-size: 1rem; 
		}
    </style>
</head>
<body>

   
    <header>
        <div class="logo">
            <img src="photo/logo.jpg" alt="DiveIn Swimming School Logo">
            <h2>DiveIn Swimming School</h2>
        </div>
    </header>

  
    <main>
        <div class="container">
            <form action="login.php" method="post">
                <h1>Login</h1>
				 <div class="role-container">
                    <label>Role</label>
                    <div class="role-options">
                        <div>
                            <input type="radio" id="student" name="role" value="student" required>
                            <label for="student">Student</label>
                        </div>
                        <div>
                            <input type="radio" id="admin" name="role" value="admin" required>
                            <label for="admin">Admin</label>
                        </div>
                    </div><br></br>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

               
                </div>

                <button type="submit">Login</button>

                <?php if (isset($error)) { echo '<div class="error">' . $error . '</div>'; } ?>

                <a href="StudReg.php" class="create-account">Don't have an account? Create account</a>
            </form>
        </div>
    </main>

    
    <footer class="footer">
        <p>&copy; 2025 DiveIn Swimming School. All rights reserved.</p>
    </footer>

</body>
</html>
