<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swimming Class Packages</title>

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


       
        .packages {
            max-width: 800px;
            margin: 2rem auto;
            padding: 1rem;
        }

        .packages h1 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2.5rem;
            color: #f1c40f;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .package-item {
            background: #ecf0f1;
            border-radius: 8px;
            text-align: center;
            padding: 1.5rem;
            color: #2c3e50;
            transition: transform 0.3s ease;
        }

        .package-item:hover {
            transform: translateY(-5px);
        }

        .package-item h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .package-item p {
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .package-item .price {
            font-size: 1.2rem;
            color: #e74c3c;
            margin-bottom: 1.5rem;
        }

        .package-item a {
            background-color: #3498db;
            color: #fff;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .package-item a:hover {
            background-color: #2980b9;
        }

        .package-item img {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        
        .reviews {
            background-color: #fff;
            color: #2c3e50;
            padding: 2rem;
            margin-top: 3rem;
            border-radius: 8px;
            max-width: 800px;
            margin: 2rem auto;
        }

        .reviews h2 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: #f39c12;
        }

        .review-item {
            margin-bottom: 1.5rem;
        }

        .review-item .stars {
            color: #f1c40f;
            font-size: 1.5rem;
        }

        .review-item p {
            font-size: 1.1rem;
            font-style: italic;
            margin-bottom: 0.5rem;
        }

        .review-item .author {
            font-weight: bold;
        }

    </style>
</head>
<body>
<?php include 'header.php'; ?>

    <div class="packages">
        <h1>Choose Your Package</h1>
        <div class="package-grid">
            <!-- Beginner Package -->
            <div class="package-item">
                <img src="photo/beginner.jpg" alt="Beginner Package Image">
                <h2>Beginner Package</h2>
                <p>Perfect for those starting out.</p>
                <p class="price">RM 200</p>
                <a href="register.php?package=Beginner">Register Now</a>
            </div>
            <!-- Intermediate Package -->
            <div class="package-item">
                <img src="photo/intermediate.jpg" alt="Intermediate Package Image">
                <h2>Intermediate Package</h2>
                <p>For swimmers with basic skills.</p>
                <p class="price">RM 350</p>
                <a href="register.php?package=Intermediate">Register Now</a>
            </div>
            <!-- Advanced Package -->
            <div class="package-item">
                <img src="photo/advanced.jpg" alt="Advanced Package Image">
                <h2>Advanced Package</h2>
                <p>Take your swimming to the next level.</p>
                <p class="price">RM 500</p>
                <a href="register.php?package=Advanced">Register Now</a>
            </div>
        </div>
    </div>

    <!--Untuk Customer Reviews Section -->
    <div class="reviews">
        <h2>What Our Customers Say</h2>
        <!-- Review 1 -->
        <div class="review-item">
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p>"The swimming lessons were amazing! The instructors were friendly, and I saw huge improvement in just a few weeks!"</p>
            <p class="author">- Sarah Tan</p>
        </div>
        <!-- Review 2 -->
        <div class="review-item">
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9734;</div>
            <p>"I love how personalized the classes are! It really helped me work on my strokes and breathing techniques."</p>
            <p class="author">- John Lim</p>
        </div>
        <!-- Review 3 -->
        <div class="review-item">
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p>"Fantastic experience! The classes were fun and structured, and I felt supported every step of the way."</p>
            <p class="author">- Maya Lee</p>
        </div>
    </div>
<?php include 'footer.php'; ?>
</body>
</html>
