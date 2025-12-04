@extends('layouts.main')

@section('content')
<h1>Career Recommendation Test</h1>
<p>Isi form berikut untuk mendapatkan rekomendasi karier.</p>

<form action="/career-test" method="POST">
    @csrf

    <label>1. Apa minat utama kamu?</label><br>
    <select name="interest" required>
        <option value="teknologi">Teknologi</option>
        <option value="bisnis">Bisnis</option>
        <option value="desain">Desain</option>
        <option value="kesehatan">Kesehatan</option>
        <option value="pendidikan">Pendidikan</option>
    </select>
    <br><br>

    <label>2. Skill yang paling kamu kuasai?</label><br>
    <select name="skill" required>
        <option value="coding">Coding</option>
        <option value="analytical">Analytical Thinking</option>
        <option value="communication">Komunikasi</option>
        <option value="creative">Kreatif</option>
        <option value="management">Manajemen</option>
    </select>
    <br><br>

    <label>3. Kamu lebih nyaman kerja seperti apa?</label><br>
    <select name="workstyle" required>
        <option value="team">Kerja tim</option>
        <option value="solo">Kerja sendiri</option>
        <option value="remote">Remote</option>
        <option value="office">Kantor</option>
    </select>
    <br><br>

    <button type="submit">Dapatkan Rekomendasi</button>

</form>
@endsection
