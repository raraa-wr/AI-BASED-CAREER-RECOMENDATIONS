@extends('layouts.main')

@section('content')
    <h1>Kontak Kami</h1>
    <p>Kirim pesan ke kami melalui form di bawah ini:</p>

    @if(session('success'))
        <div style="padding: 10px; background: #d4edda; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="/contact" method="POST">
        @csrf
        <label>Nama</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Pesan</label><br>
        <textarea name="pesan" rows="5" required></textarea><br><br>

        <button type="submit">Kirim</button>
    </form>
@endsection
