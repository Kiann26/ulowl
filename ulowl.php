<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<meta charset="UTF-8">
<meta charset="UTF-8">
    <title>Awesome HTML Website</title>

    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: #0f0f0f;
            color: white;
        }

        /* Navigation */
        nav {
            display: flex;
            justify-content: space-between;
            padding: 20px 40px;
            background: #111;
            position: sticky;
            top: 0;
        }

        nav a {
            color: #00d0ff;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
            font-size: 18px;
        }

        nav a:hover {
            color: #0ff9b2;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(to bottom right, #001f33, #00334d);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 60px;
            margin: 0;
        }

        .hero p {
            font-size: 22px;
            margin-top: 10px;
        }

        .btn {
            margin-top: 30px;
            padding: 15px 35px;
            font-size: 20px;
            background: #00d0ff;
            border: none;
            border-radius: 5px;
            color: #000;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #0ff9b2;
        }

        /* Features Section */
        .features {
            padding: 80px 40px;
            text-align: center;
            background: #151515;
        }

        .features h2 {
            font-size: 40px;
            margin-bottom: 40px;
        }

        .feature-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .feature {
            background: #1f1f1f;
            padding: 25px;
            margin: 15px;
            width: 260px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .feature:hover {
            background: #272727;
            transform: translateY(-5px);
        }

        /* Footer */
        footer {
            padding: 20px;
            background: #111;
            text-align: center;
            color: #aaa;
        }

    </style>

</head>
<body>

    <!-- Navigation Bar -->
    <nav>
        <div class="logo">🌐 AwesomeSite</div>
        <div class="menu">
            <a href="#">Home</a>
            <a href="#">Features</a>
            <a href="#">Contact</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Welcome to Your Awesome Website</h1>
        <p>Beautiful design. Clean code. 100% HTML & CSS.</p>
        <button class="btn">Get Started</button>
    </section>

    <!-- Features Section -->
    <section class="features">
        <h2>What We Offer</h2>

        <div class="feature-container">
            <div class="feature">
                <h3>🚀 Fast</h3>
                <p>Lightning-quick loading and smooth experience.</p>
            </div>

            <div class="feature">
                <h3>🎨 Beautiful</h3>
                <p>Modern, clean, visually appealing design.</p>
            </div>

            <div class="feature">
                <h3>📱 Responsive</h3>
                <p>Looks great on all devices big or small.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        © 2025 AwesomeSite — All Rights Reserved
    </footer>


</body>
</html>