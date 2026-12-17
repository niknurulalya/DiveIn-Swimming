<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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
        }

        header .navbar {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        header .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        header .logo img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        header .logo a {
            text-decoration: none;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }


      
        main {
            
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
            max-width: 500px;
            width: 100%;
            box-sizing: border-box;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="text"], input[type="email"], input[type="password"], input[type="tel"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .role-container {
            margin-bottom: 20px;
        }

        .role-options {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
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
            box-sizing: border-box;
        }

        button:hover {
            background-color: #ff8f00;
        }

            font-size: 1rem;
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
        <div class="navbar">
            <div class="logo">
                <img src="photo/logo.jpg" alt="DiveIn Swimming School Logo">
                <a href="#">DiveIn Swimming School</a>
            </div>

        </div>
    </header>

   
    <main>
        <div class="container">
            <form action="StudRegSQL.php" method="post">
                <h1>Sign Up</h1>
				
				<label for="id">ID</label>
				<input type="text" id="id" name="id" required>

                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone">

                <div class="role-container">
                    <label>Role:</label>
                    <div class="role-options">
                        <div>
                            <input type="radio" id="student" name="role" value="student" required>
                            <label for="student">Student</label>
                        </div>
                        
                    </div>
                </div>

                <button type="submit">Sign Up</button>
            </form>
        </div>
    </main>
	

    <footer class="footer">
        <p>&copy; 2025 DiveIn Swimming School. All rights reserved.</p>
    </footer>

</body>
</html>
