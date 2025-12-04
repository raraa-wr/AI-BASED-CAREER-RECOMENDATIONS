@extends('layouts.main')

@section('content')
<h1>Rekomendasi Karier Kamu</h1>

<p><strong>Karier yang cocok buat kamu adalah:</strong></p>

<h2 style="color: #007bff;">
    {{ $career }}
</h2>

<a href="/career-test">Coba Lagi</a>
@endsection
