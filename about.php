<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | DiveIn Swimming Centre</title>
    <style>
	/* General Reset */
	body, h1, h2, p, a {
		margin: 0;
		padding: 0;
		text-decoration: none;
		color: inherit;
	}

	body {
		font-family: Arial, sans-serif;
		background-color: #E8F9FF; /* Updated to the new color */
		color: #fff;
		line-height: 1.6;
	}
	
	.logo {
		display: flex;
		align-items: center; 
		gap: 10px; 
	}

	.logo img {
		width: 50px; 
		height: 50px;
		border-radius: 50%; 
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
	}


		/* About Section */
		.about {
			background: #7AB2D3;
			padding: 3rem 1rem;
			display: flex;
			justify-content: center;
			align-items: center;
		}

		.about-content {
			display: flex;
			gap: 2rem; 
			max-width: 1200px;
			margin: 0 auto;
			flex-wrap: wrap; 
		}

	
		.about-video {
			flex: 1; 
			max-width: 40%; 
		}

		.about-video video {
			width: 100%; 
			height: auto; 
			border-radius: 10px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); 
		}

	
		.about-text {
			flex: 1; 
			max-width: 50%; 
			text-align: left; 
			font-size: 1.2rem;
			margin-bottom: 1.5rem;
			line-height: 1.0;
		}

		.about h2 {
			font-size: 2.5rem;
			margin-bottom: 1rem;
			color: #000080;
		}

		.about p {
			font-size: 1.2rem;
			margin-bottom: 1.5rem;
			line-height: 1.6;
		}

		.about h3 {
			font-size: 2rem;
			color: #000080;
			margin-top: 1.5rem;
		}

		.about a.btn-primary {
			padding: 0.75rem 1.5rem;
			background: #ffc107;
			color: #000080;
			font-weight: bold;
			border: none;
			border-radius: 5px;
			transition: background 0.3s;
			text-align: center;
			display: inline-block;
			margin-top: 2rem;
		}

		.about a.btn-primary:hover {
			background: #ffda47;
		}
		
		 /* About Me Section */
		.about-me {
			background: #B9E5E8;
			padding: 2rem 1rem;
			text-align: center;
			color: black;
		}

		.about-me h3 {
			font-size: 3rem;
			margin-bottom: 1rem;
			color: #000080;
		}

		.about-me p {
			font-size: 1.2rem;
			line-height: 1.6;
			margin-bottom: 0.5rem;
		}

		/* Responsive Design for Smaller Screens */
		@media (max-width: 768px) {
			.about-content {
				flex-direction: column; 
				text-align: center; 
			}

			.about-video, .about-text {
				max-width: 100%; 
			}
		}
		/* Contact Section */
		.contact {
			background: #7AB2D3;
			padding: 3rem 1rem;
			text-align: center;
			color: black;
		}

		.contact h2 {
			font-size: 2.5rem;
			margin-bottom: 1rem;
			color: #000080;
		}

		.contact p {
			font-size: 1.2rem;
			margin-bottom: 1.5rem;
			line-height: 1.6;
		}

		.contact a {
			color: #ffc107;
			text-decoration: none;
		}

		.contact a:hover {
			color: #ffda47;
		}
		.section {
            display: flex;
            flex-wrap: wrap;
        }

        .section .text-content {
            background-color: #295F98;
            color: white;
            padding: 3rem;
            flex: 1;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .text-content h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .text-content p {
            font-size: 1rem;
            line-height: 1.6;
        }


	</style>
</head>
<body>
<?php include 'header.php'; ?>
	
<!-- About Section -->
<section id="about" class="about">
    <div class="container">
        <div class="about-content">
            <!-- Left Column: Video -->
            <div class="about-video">
                <video autoplay muted loop class="hero-video">
                    <source src="video/vidswim.mp4" type="video/mp4">
                </video>
            </div>

            <!-- Right Column: Text Content -->
            <div class="about-text">
                <h2>About Us</h2>
                <p>Welcome to DiveIn Swim School, The school has established in Malaysia since 2015. It provides a foundation for the systematic development of swimming</p>

                <h3>Our Mission</h3>
                <ul>
					<li><p>Our mission is to deliver comprehensive swim lesson program that focuses on the development of fundamental swim strokes and skills for learners of young ages and abilities. </p></li>
					<li><p>Instructors ensure swimmers get lots of in-water practice in every lesson.</p></li>
				</ul>
                <h3>What We Stand For</h3>
                <p>Every class we conducted with attention to detail, ensuring students feels fun. We value:
				<ul>
					<li>Productivity</li>
					<li>Community</li>
					<li>Passion</li> 
				</ul></p> 

                <h3>Our Story</h3>
                <p> In 2015, DiveIn was created as a heartfelt expression of affection from parent to child. From the start that swim education for children fosters essential motor, cognitive, and emotional abilities. Recognizing that worries about weather and water safety are significant for parents taking their young kids swimming, the founders proceeded to establish their initial indoor swimming center. 
Understanding that concerns about the weather and water cleanliness are important factors for parents when going swimming with young children.</p>

                <a href="home.php" class="btn-primary">Home</a>
            </div>
        </div>
    </div>
</section>

		<!-- About Me Section -->
		<section class="about-me">
			<div class="container">
				<h3> Our Vision</h3>
				<p>We make drowning a non-event by teaching babies to swim before they can walk. Our vision is to establish at least 50 indoor heated pools to provide swimming lessons for 20,000 children by year 2030.</p>

		</div>
		</section>

			<section class="section">
				<div class="text-content">
					<h1> ABOUT FOUNDER</h1>
					<p>The founders of DiveIn are Nik Nurul Alya, Aina Amanina, Ainin Sofia and NorHalili</p>
					<p>  four friends who work together to achieve the same goal. The name DiveIn is a combination of two words that mean "to start doing things energetically to achieve something"</p>
				</div>
				<div class="image">
				<img src="photo/founder.jpg" alt="Girl Shade"></div>
			</section>
			
		<!-- Contact Section -->
		<section id="contact" class="contact">
			<div class="container">
				<h2>Contact Information</h2>
				<p>Have any questions or inquiries? Feel free to reach out to us!</p>
				<p>Email: diveinswimschool@gmail.com</p>
				<p>Phone: 6011 555 897</p>
			</div>
		</section>

<?php include 'footer.php'; ?>

</body>
</html>
