
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Penugasan Kurir</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
        }

        h2 {
            color: #333;
        }

        .tambah {
            display: inline-block;
            padding: 10px 15px;
            background: #198754;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .aktif {
            color: green;
            font-weight: bold;
        }

        .selesai {
            color: blue;
        }

        .dibatalkan {
            color: red;
        }

        button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 7px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .pesan {
            padding: 10px;
            margin-bottom: 15px;
            background: #d1e7dd;
            color: #0f5132;
        }

        .error {
            background: #f8d7da;
            color: #842029;
        }
    </style>
</head>
<body>

    <h2>Manajemen Penugasan Kurir</h2>

    <a href="{{ route('admin.penugasan.create') }}" class="tambah">
        + Tambah Penugasan
    </a>

    @if(session('success'))
        <div class="pesan">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="pesan error">{{ session('error') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Resi</th>
                <th>Nama Penerima</th>
                <th>Nama Kurir</th>
                <th>Tanggal Penugasan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($penugasan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->paket->nomor_resi ?? '-' }}</td>
                    <td>{{ $item->paket->nama_penerima ?? '-' }}</td>
                    <td>{{ $item->kurir->nama ?? '-' }}</td>
                    <td>{{ $item->tanggal_penugasan }}</td>
                    <td>
                        @if($item->status_penugasan == 'Aktif')
                            <span class="aktif">Aktif</span>
                        @elseif($item->status_penugasan == 'Selesai')
                            <span class="selesai">Selesai</span>
                        @else
                            <span class="dibatalkan">Dibatalkan</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status_penugasan == 'Aktif')
                            <form action="{{ route('admin.penugasan.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin membatalkan penugasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Batalkan</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada data penugasan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
