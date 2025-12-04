<h2>Hasil Rekomendasi Karir</h2>

@foreach ($careers as $career)
    <div style="margin-bottom: 20px;">
        <h3>{{ $career['name'] }}</h3>
        <p>{{ $career['description'] }}</p>
        <strong>Score: {{ $career['score'] }}</strong>
    </div>
@endforeach

<a href="/career-test">Kembali</a>
<h2>Rekomendasi Karir Teratas</h2>

@foreach ($careers as $career)
    <div style="padding:15px; border:1px solid #ddd; margin-bottom:10px; border-radius:5px;">
        <h3>{{ $career['name'] }}</h3>
        <p>{{ $career['description'] }}</p>
        <p>Required Skills: {{ implode(', ', $career['required_skill']) }}</p>
        <h4>Career Fit Score: {{ number_format($career['score'], 2) }}</h4>
    </div>
@endforeach

<a href="/career-test">Kembali ke Kuis</a>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Rekomendasi Karir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-200 via-white to-purple-200 min-h-screen py-10">

    <div class="max-w-4xl mx-auto bg-white/70 backdrop-blur-lg shadow-lg p-10 rounded-3xl">

        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">
            Hasil Rekomendasi Karier Kamu
        </h2>

        @foreach ($careers as $career)
            <div class="p-5 mb-4 bg-white shadow rounded-2xl border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">{{ $career['name'] }}</h3>
                <p class="text-gray-600">{{ $career['description'] }}</p>
                <p class="mt-2 font-semibold text-indigo-700">
                    Skor Kecocokan: {{ number_format($career['score'], 2) }}
                </p>
            </div>
        @endforeach

        <a href="/career-test"
           class="mt-6 inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl shadow-md transition">
            Ulangi Tes
        </a>

    </div>

</body>
</html>

