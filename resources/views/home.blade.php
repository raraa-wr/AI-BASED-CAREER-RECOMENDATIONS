<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <h1>AI BASED CAREER RECOMENDATION</h1>
</body>
</html>
@extends('layouts.main')

@section('content')
    <h1>Selamat Datang!</h1>
    <p>Ini adalah halaman Home website Laravel kamu.</p>
@endsection
@extends('layout')

@section('content')

<div class="center-box">
    <h1 class="title">AI Career Recommender</h1>
    <p class="desc">
        Temukan rekomendasi karir terbaik berdasarkan minat, kepribadian,
        dan kemampuanmu — dengan sistem cerdas berbasis Artificial Intelligence.
    </p>

    <a href="/career" class="start-btn">Mulai Sekarang</a>
</div>

@endsection
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Career Recommendation App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-200 via-white to-pink-200">

    @include('components.navbar')

    <div class="h-[80vh] flex flex-col items-center justify-center text-center px-6">
        <h1 class="text-5xl font-extrabold text-gray-800 drop-shadow-lg">
            Temukan Karier Terbaik Untuk Masa Depanmu
        </h1>

        <p class="text-gray-600 mt-4 max-w-xl text-lg">
            Jawab beberapa pertanyaan singkat, biarkan AI kami menganalisis minat,
            kepribadian, dan kemampuanmu untuk memberikan rekomendasi karier yang paling cocok.
        </p>

        <a href="/career" 
           class="mt-8 bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-full shadow-lg text-lg font-semibold transition">
            Mulai Sekarang
        </a>
    </div>

</body>
</html>
