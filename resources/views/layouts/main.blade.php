<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'AI BASED CAREER RECOMENDATION' }}</title>
    <style>
        body { font-family: 'Times New Roman'; margin: 0; padding: 0; }
        nav { background: #d2b0b0ff; padding: 15px; }
        nav a { color: white; margin-right: 20px; text-decoration: none; }
        footer { background: #eee; padding: 15px; text-align: center; margin-top: 50px; }
    </style>
</head>
<body>

<nav>
    <a href="/">Home</a>
    <a href="/about">About</a>
    <a href="/contact">Contact</a>
</nav>

<div style="padding: 30px;">
    @yield('content')
</div>

<footer>
    © {{ date('Y') }} My Laravel Website
</footer>

</body>
</html>
