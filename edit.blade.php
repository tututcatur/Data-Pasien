<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pasien</title>
    
    <style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #eef4fb;
        margin: 0;
        padding: 35px;
        color: #263445;
    }

    h2 {
        color: #1769aa;
        text-align: center;
    }

    form {
        background: white;
        max-width: 550px;
        margin: 25px auto;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.10);
    }

    label {
        font-weight: bold;
        color: #34495e;
    }

    input, textarea, select {
        width: 100%;
        padding: 11px;
        margin-top: 7px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
    }

    input:focus, textarea:focus, select:focus {
        outline: none;
        border-color: #1976d2;
    }

    button {
        background: #1976d2;
        color: white;
        border: none;
        padding: 11px 18px;
        border-radius: 6px;
        cursor: pointer;
    }

    button:hover {
        background: #0d47a1;
    }

    a {
        display: inline-block;
        background: #64748b;
        color: white;
        padding: 11px 18px;
        border-radius: 6px;
        text-decoration: none;
    }

    a:hover {
        background: #475569;
    }
    </style>
</head>
<body>

    <h2>Form Edit Pasien</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('patients.update', $patient->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>NIK:</label><br>
        <input type="text" name="nik"
               value="{{ old('nik', $patient->nik) }}">
        <br><br>

        <label>Nama Pasien:</label><br>
        <input type="text" name="name"
               value="{{ old('name', $patient->name) }}">
        <br><br>

        <label>Alamat:</label><br>
        <textarea name="address">{{ old('address', $patient->address) }}</textarea>
        <br><br>

        <label>Tanggal Lahir:</label><br>
        <input type="date" name="date_of_birth"
               value="{{ old('date_of_birth', $patient->date_of_birth) }}">
        <br><br>

        <label>Jenis Kelamin:</label><br>
        <select name="gender">
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="L" {{ old('gender', $patient->gender) == 'L' ? 'selected' : '' }}>
                Laki-laki
            </option>
            <option value="P" {{ old('gender', $patient->gender) == 'P' ? 'selected' : '' }}>
                Perempuan
            </option>
        </select>
        <br><br>

        <label>Nomor Telepon:</label><br>
        <input type="text" name="phone_number"
               value="{{ old('phone_number', $patient->phone_number) }}">
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('patients.index') }}">Kembali</a>
    </form>

</body>
</html>