<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Admin</title>
    <style>
	
	.main-content {
		text-align: center;
		margin-top: 50px; 
	}

	.main-content h1 {
		font-size: 2.5rem;
		margin-bottom: 1.5rem;
		color: #ffc107; 
	}

	.main-content p {
		color: black; 
		font-size: 1.2rem;
	}

	.main-content img {
		width: 200px;  
		height: 200px; 
		border-radius: 50%;
		margin-bottom: 1rem;
	}

	.footer {
		background: #6096B4;
		padding: 2rem 0;
		text-align: center;
		color: white;
	}

    </style>
</head>
<body>

<?php include 'headeradmin.php'; ?>

<section class="main-content">
    <h1>HI ADMIN!</h1>
    <p>As an administrator, you can oversee and manage registration and borrowing of tools</p>
    <p>Ensure smooth operations and provide an excellent experience for our students and instructors!</p><br>
    <img src="photo/adminavatar.png" alt="Admin Avatar">
</section>

<?php include 'footer.php'; ?>

</body>
</html>
