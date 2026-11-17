
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penugasan Kurir</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
        }

        .container {
            background: white;
            max-width: 550px;
            padding: 25px;
            border-radius: 8px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
        }

        select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #198754;
            color: white;
        }

        a {
            background: #6c757d;
            color: white;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        .pesan {
            background: #f8d7da;
            color: #842029;
            padding: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Tambah Penugasan Kurir</h2>

    @if(session('error'))
        <div class="pesan">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="pesan">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.penugasan.store') }}" method="POST">
        @csrf

        <label>Pilih Paket</label>
        <select name="paket_id" required>
            <option value="">-- Pilih Paket --</option>

            @foreach($paket as $item)
                <option value="{{ $item->id }}"
                    {{ old('paket_id') == $item->id ? 'selected' : '' }}>
                    {{ $item->nomor_resi }} - {{ $item->nama_penerima }}
                </option>
            @endforeach
        </select>

        @if($paket->isEmpty())
            <small>Tidak ada paket berstatus Menunggu yang belum ditugaskan.</small>
        @endif

        <label>Pilih Kurir</label>
        <select name="kurir_id" required>
            <option value="">-- Pilih Kurir --</option>

            @foreach($kurir as $item)
                <option value="{{ $item->id }}"
                    {{ old('kurir_id') == $item->id ? 'selected' : '' }}>
                    {{ $item->nama }} - {{ $item->kode_kurir }}
                </option>
            @endforeach
        </select>

        @if($kurir->isEmpty())
            <small>Belum ada kurir aktif.</small>
        @endif

        <br>

        <button type="submit"
            {{ $paket->isEmpty() || $kurir->isEmpty() ? 'disabled' : '' }}>
            Simpan Penugasan
        </button>

        <a href="{{ route('admin.penugasan.index') }}">Kembali</a>
    </form>

</div>

</body>
</html>
