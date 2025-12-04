<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Career Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-200 via-white to-pink-200 min-h-screen py-10">

    <div class="max-w-3xl mx-auto bg-white/70 backdrop-blur-lg shadow-lg rounded-3xl p-10">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">
            Career Assessment Test
        </h2>

        <form action="{{ route('career.result') }}" method="POST">
            @csrf

            <!-- INTEREST -->
            <h3 class="font-semibold text-lg mt-4 text-gray-700">Minat</h3>
            <p class="text-sm text-gray-500 mb-2">Nilai 1–5</p>

            <div class="grid grid-cols-1 gap-4">
                @for ($i = 1; $i <= 5; $i++)
                    <div>
                        <label class="text-gray-700">Pertanyaan Minat {{ $i }}</label>
                        <input type="number" name="interest[]" min="1" max="5" required
                            class="w-full p-3 mt-1 rounded-xl border border-gray-300">
                    </div>
                @endfor
            </div>

            <!-- PERSONALITY -->
            <h3 class="font-semibold text-lg mt-6 text-gray-700">Kepribadian</h3>
            <p class="text-sm text-gray-500 mb-2">Nilai 1–5</p>

            <div class="grid grid-cols-1 gap-4">
                @for ($i = 1; $i <= 5; $i++)
                    <div>
                        <label class="text-gray-700">Pertanyaan Kepribadian {{ $i }}</label>
                        <input type="number" name="personality[]" min="1" max="5" required
                            class="w-full p-3 mt-1 rounded-xl border border-gray-300">
                    </div>
                @endfor
            </div>

            <!-- SKILL -->
            <h3 class="font-semibold text-lg mt-6 text-gray-700">Skill</h3>
            <p class="text-sm text-gray-500 mb-2">Nilai 1–5</p>

            <div class="grid grid-cols-1 gap-4">
                @for ($i = 1; $i <= 5; $i++)
                    <div>
                        <label class="text-gray-700">Pertanyaan Skill {{ $i }}</label>
                        <input type="number" name="skill[]" min="1" max="5" required
                            class="w-full p-3 mt-1 rounded-xl border border-gray-300">
                    </div>
                @endfor
            </div>

            <button
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 mt-8 rounded-xl font-semibold shadow-md transition">
                Lihat Rekomendasi Karier
            </button>
        </form>
    </div>

</body>
</html>
