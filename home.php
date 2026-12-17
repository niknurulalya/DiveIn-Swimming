<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DiveIn Swim School</title>
    <style>
	
	body, h1, h2, p, a {
		margin: 0;
		padding: 0;
		text-decoration: none;
		color: inherit;
	}

	
	.hero {
		background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('photo/hero-background.jpg') center/cover no-repeat;
		height: 100vh;
		display: flex;
		justify-content: center;
		align-items: center;
		text-align: center;
	}

	.hero-content h1 {
		font-size: 3rem;
		margin-bottom: 1rem;
		color: #ffc107;
	}

	.hero-content p {
		font-size: 1.2rem;
		margin-bottom: 2rem;
	}

	.btn-primary {
		padding: 0.75rem 1.5rem;
		background: #ffda47; /* hitam */
		color: #4A628A; /* biru*/
		font-weight: bold;
		border: none;
		border-radius: 5px;
		transition: background 0.3s;
	}

	.btn-primary:hover {
		background: #8bb9d8; 
	}
	.hero {
		position: relative;
		height: 100vh; 
		display: flex;
		justify-content: center;
		align-items: center;
		text-align: center;
		overflow: hidden;
	}

	.hero-video {
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		object-fit: cover; 
		z-index: -1; 
	}

	.hero-content {
		position: relative; 
		z-index: 1;
	}


	
	.about {
		background: #6096B4; 
		padding: 3rem 0;
		text-align: center;
	}

	.about h2 {
		font-size: 2.5rem;
		margin-bottom: 1rem;
		color: #ffc107;
	}

	
	.catalog-preview {
		padding: 3rem 0;
	}

	.catalog-preview h2 {
		text-align: center;
		font-size: 2.5rem;
		margin-bottom: 2rem;
		color: #ffc107;
	}

	.catalog-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
		gap: 2rem;
	}

	.catalog-item {
		background: #6096B4; /* Light blue background */
		padding: 1rem;
		border-radius: 10px;
		text-align: center;
		transition: transform 0.3s;
	}

	.catalog-item img {
		width: 100%; 
		height: 400px; 
		object-fit: cover; 
		border-radius: 10px;
		margin-bottom: 1rem;
	}


	.catalog-item h3 {
		font-size: 1.5rem;
		margin-bottom: 0.5rem;
		color: #ffc107;
	}

	.catalog-item p {
		font-size: 1.2rem;
	}

	.catalog-item:hover {
		transform: scale(1.05);
	}

	.btn-secondary {
		display: block;
		margin: 2rem auto;
		padding: 0.75rem 1.5rem;
		background: #ffda47; 
		color: #4A628A; 
		font-weight: bold;
		border: none;
		border-radius: 5px;
		text-align: center;
		width: fit-content;
		transition: background 0.3s;
	}

	.btn-secondary:hover {
		background: #8bb9d8; 
	}

	
.section {
            display: flex;
            flex-wrap: wrap;
        }

        .section .text-content {
            background-color: #fcb2c7;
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

        .section .image {
			flex: 1;
			min-height: 500px; /* Boleh disesuaikan */
		}

        .info-section {
            display: flex;
        }

        .info-box {
            flex: 1;
            padding: 2rem;
            text-align: center;
			color: black;
        }

        .info-box:nth-child(1) {
            background-color: #f3d3d8;
        }

        .info-box:nth-child(2) {
            background-color: #d3e8f7;
        }

        .info-box:nth-child(3) {
            background-color: #c4e3d2;
        }

        .info-box img {
            margin-bottom: 1rem;
            width: 50px;
            height: 50px;
        }

        .info-box h3 {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #000080;
        }
		



	</style>
</head>
<body>
<?php include 'header.php'; ?>

    
    <section class="hero">
        <video autoplay muted loop class="hero-video">
            <source src="video/vidhome.mp4" type="video/mp4">
        </video>
        <div class="hero-content">
            <h1>Welcome to DiveIn!</h1>
            <p>Discover the joy of swimming with professional instructors and safe environments.</p>
            <a href="package.php" class="btn-primary">View Package</a>
        </div>
    </section>

  
    <section id="about" class="about">
        <div class="container">
            <h2>About DiveIn</h2>
            <p>Our swimming classes are designed for young ages and skill levels. Join us to improve your skills and have fun!</p>
        </div>
    </section>

   
    <section id="catalog" class="catalog-preview">
        <div class="container">
            <h2>Our Classes</h2>
            <div class="catalog-grid">
                <div class="catalog-item">
                    <img src="photo/babyswim.jpg" alt="Jersey 1">
                    <h3>Beginner Classes</h3>
                </div>
                <div class="catalog-item">
                    <img src="photo/infantswim.jpg" alt="Jersey 2">
                    <h3>Intermediate Classes</h3>
                </div>
                <div class="catalog-item">
                    <img src="photo/budakbesarswim.jpg" alt="Jersey 3">
                    <h3>Advanced Classes</h3>
                </div>
            </div>
            <a href="register.php" class="btn-secondary">Register Now</a>
        </div>
    </section>

    <section class="section">
    <div class="text-content">
        <h1>SINCE 2015</h1>
        <p>At DiveIn Swimming School, we are committed to providing a safe, clean, and fun learning environment for children of all ages.</p>
        <p>As a trusted leader in kids' swimming education, we offer top-notch teaching methods to help young swimmers build confidence and develop essential water skills.</p>
    </div>
    <div class="image" style="background: url('photo/girlorange.jpg') center/cover no-repeat;"></div>
</section>

    <section class="info-section">
        <div class="info-box">
            <img src="photo/buoy.jpg" alt="buoy">
            <h3>DEDICATED INSTRUCTOR</h3>
			<p>Fully-trained in house, our professional instructors have undergone strict training and stringent rounds of selections, making them well-equipped in guiding you to feel at ease in teaching your little ones to swim. <p>
        </div>
        <div class="info-box">
            <img src="photo/buoy.jpg" alt="buoy">
            <h3>CRYSTAL CLEAR WATERS</h3>
			<p>Our pools run on excellent salt chlorination, combined with a UV filter, safely eliminating bacteria and other by-products. Enjoy our warm, crystal clear waters without the shivers, stinging eyes, and dry hair and skin!<p>
        </div>
        <div class="info-box">
            <img src="photo/buoy.jpg" alt="buoy">
            <h3>PROVEN CURICULUM</h3>
			<p>Our educational methods come from 14 years of R&D with our parents and children which resulted in a deep understanding of the most effective teaching.<p>
        </div>
    </section>
	
<?php include 'footer.php'; ?>

</body>
</html>