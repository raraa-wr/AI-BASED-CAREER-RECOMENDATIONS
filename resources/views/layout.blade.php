<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Career Recommender</title>

    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background: #f7f9fc;
        }

        /* 🌈 Bubble Navbar */
        .navbar {
            display: flex;
            justify-content: center;
            gap: 25px;
            padding: 18px;
            background: #ffffffcc;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e5e5e5;
        }

        .nav-bubble {
            padding: 12px 25px;
            border-radius: 30px;
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
            text-decoration: none;
            font-weight: 600;
            color: #333;
        }

        .nav-bubble:hover {
            background: #ff8fb1;
            color: white;
            transform: translateY(-3px);
        }

        /* Center section */
        .center-box {
            text-align: center;
            margin-top: 90px;
        }

        .title {
            font-size: 42px;
            font-weight: 700;
            color: #333;
        }

        .desc {
            font-size: 18px;
            width: 60%;
            margin: 15px auto;
            color: #555;
        }

        /* 🌟 Start Button */
        .start-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 40px;
            background: #ff6fa5;
            border-radius: 30px;
            color: white;
            font-size: 18px;
            text-decoration: none;
            transition: 0.3s;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(255, 111, 165, 0.4);
        }

        .start-btn:hover {
            background: #e85e97;
            transform: translateY(-4px);
        }

        /* Footer */
        footer {
            margin-top: 80px;
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <a href="/" class="nav-bubble">Home</a>
        <a href="/career" class="nav-bubble">Start Test</a>
        <a href="/login" class="nav-bubble">Login</a>
        <a href="/about" class="nav-bubble">About</a>
    </div>

    @yield('content')

    <footer>
        © 2025 AI Career Recommender
    </footer>
</body>
</html>
