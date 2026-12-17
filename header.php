<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    <style>
       
        body, h1, h2, p, a {
            margin: 0;
            padding: 0;
            text-decoration: none;
            color: inherit;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #E8F9FF;
            color: #fff;
            line-height: 1.6;
        }

        /* Header Styles */
        header {
            background-color: #295F98; 
            color: #fff;
            padding: 1rem 0;
        }

        header .navbar {
            display: flex;
            justify-content: space-between;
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

        header .nav-links {
            list-style: none;
            display: flex;
        }

        header .nav-links li {
            margin-left: 20px;
        }

        header .nav-links a {
            text-decoration: none;
            color: #fff;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        header .nav-links a:hover {
            color: #ff6347; 
        }

       
        .logout-btn {
            background-color: #FFEB3B; 
            color: #4A628A;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #fdd835; 
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <img src="photo/logo.jpg" alt="StarStyle Logo" class="logo-image">
                    <a href="home.php">DiveIn Swimming School</a>
                </div>
                <ul class="nav-links">
                    <li><a href="home.php">HOME</a></li>
                    <li><a href="profile.php">PROFILE</a></li>
                    <li><a href="package.php">PACKAGE</a></li>
                    <li><a href="about.php">ABOUT</a></li>
					<li><a href="login.php">LOG OUT</a></li>
                </ul>
                
            </nav>
        </div>
    </header>
</body>
</html>
