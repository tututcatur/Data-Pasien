<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien</title>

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
        margin-bottom: 25px;
    }

    a {
        display: inline-block;
        background: #1976d2;
        color: white;
        padding: 10px 16px;
        text-decoration: none;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    a:hover {
        background: #0d47a1;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        border-radius: 8px;
        overflow: hidden;
    }

    th {
        background: #1976d2;
        color: white;
        padding: 13px;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #e1e8f0;
        text-align: center;
    }

    tr:nth-child(even) {
        background: #f3f8fd;
    }

    button {
        background: #e53935;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #b71c1c;
    }

    form {
        display: inline;
    }
    </style>
</head>
<body>

    <h2>Data Pasien Klinik</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('patients.create') }}">Tambah Pasien</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>No. Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($patients as $patient)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $patient->nik }}</td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->address }}</td>
                    <td>{{ $patient->date_of_birth }}</td>
                    <td>{{ $patient->gender }}</td>
                    <td>{{ $patient->phone_number }}</td>
                    <td>
                        <a href="{{ route('patients.edit', $patient->id) }}">Edit</a>

                        <form action="{{ route('patients.destroy', $patient->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data pasien.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>