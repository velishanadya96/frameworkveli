<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hasil Panen</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 30px; }
        .container { max-width: 900px; margin: auto; }
        h2 { color: #2d6a4f; margin-bottom: 20px; font-size: 24px; }
        hr { border: 1px solid #b7e4c7; margin-bottom: 30px; }

        /* FORM */
        .form-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .form-card h3 { color: #1b4332; margin-bottom: 16px; font-size: 18px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-group input {
            width: 100%; padding: 10px 14px;
            border: 1px solid #d1d5db; border-radius: 8px;
            font-size: 14px; transition: border 0.2s;
        }
        .form-group input:focus { outline: none; border-color: #2d6a4f; }
        .form-group .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .btn-submit {
            background: #2d6a4f; color: white;
            padding: 10px 24px; border: none;
            border-radius: 8px; cursor: pointer;
            font-size: 15px; font-weight: 600;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: #1b4332; }

        /* ALERT */
        .alert-success {
            background: #d1fae5; color: #065f46;
            padding: 12px 16px; border-radius: 8px;
            margin-bottom: 20px; border-left: 4px solid #2d6a4f;
        }

        /* TABLE */
        .table-card {
            background: white; border-radius: 12px;
            padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .table-card h3 { color: #1b4332; margin-bottom: 16px; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #2d6a4f; color: white; }
        thead th { padding: 12px 16px; text-align: left; font-size: 14px; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        tbody tr:hover { background: #ecfdf5; }
        tbody td { padding: 12px 16px; font-size: 14px; color: #374151; border-bottom: 1px solid #e5e7eb; }
        .badge {
            background: #d1fae5; color: #065f46;
            padding: 3px 10px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🌾 Sistem Data Hasil Panen Pertanian</h2>
    <hr>

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    <!-- FORM INPUT -->
    <div class="form-card">
        <h3>➕ Tambah Data Panen</h3>
        <form action="{{ url('/data-panen/store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Komoditas</label>
                <input type="text" name="nama_komoditas" placeholder="Contoh: Padi, Jagung..." value="{{ old('nama_komoditas') }}">
                @error('nama_komoditas')
                    <div class="error">⚠ {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label>Jumlah (Kg)</label>
                <input type="number" name="jumlah_kg" placeholder="Contoh: 500" value="{{ old('jumlah_kg') }}">
                @error('jumlah_kg')
                    <div class="error">⚠ {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label>Tanggal Panen</label>
                <input type="date" name="tanggal_panen" value="{{ old('tanggal_panen') }}">
            </div>
            <button type="submit" class="btn-submit">Simpan Data</button>
        </form>
    </div>

    <!-- TABEL DATA -->
    <div class="table-card">
        <h3>📋 Daftar Hasil Panen</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Komoditas</th>
                    <th>Jumlah (Kg)</th>
                    <th>Tanggal Panen</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dataPanen as $index => $item)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama_komoditas }}</td>
                    <td align="center"><span class="badge">{{ $item->jumlah_kg }} Kg</span></td>
                    <td align="center">{{ $item->tanggal_panen }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>