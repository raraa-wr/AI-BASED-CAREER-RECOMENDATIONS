@extends('layout')

@section('content')

<style>
    .login-box {
        margin: 80px auto;
        width: 380px;
        background: #fff;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        text-align: center;
    }

    .login-box input {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #ddd;
        margin-bottom: 15px;
        font-size: 15px;
    }

    .login-btn {
        width: 100%;
        padding: 12px;
        background: #ff6fa5;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-btn:hover {
        background: #e85e97;
        transform: translateY(-3px);
    }
</style>

<div class="login-box">
    <h2>Login</h2>
    <form action="/login" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button class="login-btn">Masuk</button>
    </form>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-purple-300 via-white to-blue-200 flex items-center justify-center h-screen">

    <div class="bg-white/70 backdrop-blur-lg p-10 rounded-3xl shadow-lg w-full max-w-md">

        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Login</h2>

        <form action="/login" method="POST">
            @csrf

            <div class="mb-4">
                <label class="text-gray-700 font-semibold">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    class="w-full px-4 py-3 mt-1 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    required>
            </div>

            <div class="mb-6">
                <label class="text-gray-700 font-semibold">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    class="w-full px-4 py-3 mt-1 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    required>
            </div>

            <button 
                type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-semibold shadow-md transition">
                Login
            </button>
        </form>

    </div>

</body>
</html>

@endsection
