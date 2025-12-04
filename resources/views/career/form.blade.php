<!DOCTYPE html>
<html>
<head>
    <title>Career Form</title>
</head>
<body>
    <h1>Career Recommendation - User Data</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('career.store') }}" method="POST">
        @csrf

        <label>Usia:</label>
        <input type="number" name="age" required><br><br>

        <label>Minat:</label>
        <input type="text" name="interest" required><br><br>

        <label>Skill:</label>
        <input type="text" name="skills" required><br><br>

        <label>Pelajaran Favorit:</label>
        <input type="text" name="favorite_subject" required><br><br>

        <button type="submit">Simpan Data</button>
    </form>

</body>
</html>
