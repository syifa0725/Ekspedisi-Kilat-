<?php

namespace App\Services;

use RuntimeException;

class ImportCsvService
{
    /**
     * Membaca file CSV dan mencocokkan kolomnya.
     */
    public function bacaCsv(string $path, array $kolomWajib): array
    {
        if (!file_exists($path)) {
            throw new RuntimeException('File CSV tidak ditemukan.');
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException('File CSV tidak bisa dibuka.');
        }

        try {
            $header = fgetcsv($handle, 0, ',', '"', '\\');

            if ($header === false) {
                throw new RuntimeException('File CSV kosong.');
            }

            // Membersihkan nama kolom dan karakter BOM Excel.
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

            $header = array_map(function ($kolom) {
                return trim((string) $kolom);
            }, $header);

            // Memastikan semua kolom wajib tersedia.
            foreach ($kolomWajib as $kolom) {
                if (!in_array($kolom, $header, true)) {
                    throw new RuntimeException(
                        "Kolom wajib '{$kolom}' tidak ditemukan."
                    );
                }
            }

            if (count($header) !== count(array_unique($header))) {
                throw new RuntimeException('Ada nama kolom CSV yang duplikat.');
            }

            $data = [];
            $dilewati = [];
            $nomorBaris = 1;

            while (($baris = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $nomorBaris++;

                // Lewati baris kosong.
                if ($baris === [null] || $baris === []) {
                    continue;
                }

                // Lewati baris yang jumlah kolomnya tidak sesuai.
                if (count($baris) !== count($header)) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Jumlah kolom tidak sesuai.'
                    ];

                    continue;
                }

                $baris = array_map(function ($nilai) {
                    return trim((string) $nilai);
                }, $baris);

                $dataBaris = array_combine($header, $baris);

                $data[] = [
                    'nomor_baris' => $nomorBaris,
                    'data' => $dataBaris
                ];
            }

            return [
                'data' => $data,
                'dilewati' => $dilewati,
                'jumlah_dibaca' => count($data) + count($dilewati)
            ];
        } finally {
            fclose($handle);
        }
    }

    /**
     * Import master zona dan tarif dari CSV.
     * Tarif yang sudah ada tidak akan ditimpa.
     */
    public function importTarif(string $path): array
    {
        $hasil = $this->bacaCsv($path, [
            'zona',
            'nama_zona',
            'tarif_per_kg'
        ]);

        $berhasil = 0;
        $dilewati = $hasil['dilewati'];

        foreach ($hasil['data'] as $baris) {
            $data = $baris['data'];
            $nomorBaris = $baris['nomor_baris'];

            $zona = trim($data['zona']);
            $namaZona = trim($data['nama_zona']);
            $tarif = trim($data['tarif_per_kg']);

            if (
                $zona === '' ||
                $namaZona === '' ||
                !is_numeric($tarif) ||
                (float) $tarif <= 0
            ) {
                $dilewati[] = [
                    'baris' => $nomorBaris,
                    'alasan' => 'Data zona, nama zona, atau tarif tidak valid.'
                ];

                continue;
            }

            // Jangan menimpa tarif yang sudah ada.
            if (\App\Models\Tarif::where('zona', $zona)->exists()) {
                $dilewati[] = [
                    'baris' => $nomorBaris,
                    'alasan' => 'Zona sudah tersedia di database.'
                ];

                continue;
            }

            \App\Models\Tarif::create([
                'zona' => $zona,
                'nama_zona' => $namaZona,
                'tarif_per_kg' => $tarif,
                'status_aktif' => true
            ]);

            $berhasil++;
        }

        return [
            'berhasil' => $berhasil,
            'jumlah_dilewati' => count($dilewati),
            'dilewati' => $dilewati
        ];
    }
	
	    /**
     * Import data pelanggan dari CSV.
     * Nomor telepon dinormalisasi agar formatnya seragam.
     */
    public function importPelanggan(string $path): array
    {
        $hasil = $this->bacaCsv($path, [
            'nama',
            'telepon',
            'alamat',
            'kota'
        ]);

        $berhasil = 0;
        $dilewati = $hasil['dilewati'];

        foreach ($hasil['data'] as $baris) {
            $data = $baris['data'];
            $nomorBaris = $baris['nomor_baris'];

            $nama = trim($data['nama']);
            $telepon = preg_replace('/\D/', '', $data['telepon']);
            $alamat = trim($data['alamat']);
            $kota = trim($data['kota']);

            // Menyamakan awalan nomor telepon menjadi 08.
            if (str_starts_with($telepon, '62')) {
                $telepon = '0' . substr($telepon, 2);
            } elseif (str_starts_with($telepon, '8')) {
                $telepon = '0' . $telepon;
            }

            if (
                $nama === '' ||
                $alamat === '' ||
                $kota === '' ||
                !preg_match('/^08[0-9]{8,13}$/', $telepon)
            ) {
                $dilewati[] = [
                    'baris' => $nomorBaris,
                    'alasan' => 'Nama, alamat, kota, atau nomor telepon tidak valid.'
                ];

                continue;
            }

            // Mencegah pelanggan ganda berdasarkan nomor telepon.
            if (\App\Models\Pelanggan::where('nomor_telepon', $telepon)->exists()) {
                $dilewati[] = [
                    'baris' => $nomorBaris,
                    'alasan' => 'Nomor telepon pelanggan sudah terdaftar.'
                ];

                continue;
            }

            \App\Models\Pelanggan::create([
                'nama' => $nama,
                'nomor_telepon' => $telepon,
                'alamat' => $alamat,
                'kota' => $kota
            ]);

            $berhasil++;
        }

        return [
            'berhasil' => $berhasil,
            'jumlah_dilewati' => count($dilewati),
            'dilewati' => $dilewati
        ];
    }

	    /**
     * Import data kurir dari CSV.
     */
    public function importKurir(string $path): array
    {
        $hasil = $this->bacaCsv($path, [
            'kode',
            'nama',
            'telepon'
        ]);

        $berhasil = 0;
        $dilewati = $hasil['dilewati'];

        foreach ($hasil['data'] as $baris) {
            $data = $baris['data'];
            $nomorBaris = $baris['nomor_baris'];

            $kode = strtoupper(trim($data['kode']));
            $nama = trim($data['nama']);
            $telepon = preg_replace('/\D/', '', $data['telepon']);

            if (str_starts_with($telepon, '62')) {
                $telepon = '0' . substr($telepon, 2);
            } elseif (str_starts_with($telepon, '8')) {
                $telepon = '0' . $telepon;
            }

            if (
                $kode === '' ||
                $nama === '' ||
                !preg_match('/^08[0-9]{8,13}$/', $telepon)
            ) {
                $dilewati[] = [
                    'baris' => $nomorBaris,
                    'alasan' => 'Kode, nama, atau nomor telepon tidak valid.'
                ];

                continue;
            }

            if (\App\Models\User::where('kode_kurir', $kode)->exists()) {
                $dilewati[] = [
                    'baris' => $nomorBaris,
                    'alasan' => 'Kode kurir sudah terdaftar.'
                ];

                continue;
            }

            \App\Models\User::create([
                'nama' => $nama,
                'kode_kurir' => $kode,
                'nomor_telepon' => $telepon,
                'role' => 'kurir',
                'status_aktif' => true,
                'wajib_ganti_password' => true,
                'password' => \Illuminate\Support\Facades\Hash::make(
                    \Illuminate\Support\Str::random(16)
                )
            ]);

            $berhasil++;
        }

        return [
            'berhasil' => $berhasil,
            'jumlah_dilewati' => count($dilewati),
            'dilewati' => $dilewati
        ];
    }

	
    /**
     * Import data paket historis dari CSV.
     */
    public function importPaketHistoris(string $path): array
    {
        $hasil = $this->bacaCsv($path, [
            'no_resi',
            'tanggal_terima',
            'pengirim',
            'penerima',
            'telepon_penerima',
            'kota_tujuan',
            'berat_kg',
            'layanan',
            'status',
            'kode_kurir',
            'nilai_cod'
        ]);

        $berhasil = 0;
        $dilewati = $hasil['dilewati'];
        $peringatan = [];

        $pelanggan = \App\Models\Pelanggan::all();
        $admin = \App\Models\User::where('role', 'admin')->first()
            ?? \App\Models\User::first();

        foreach ($hasil['data'] as $baris) {
            $data = $baris['data'];
            $nomorBaris = $baris['nomor_baris'];

            try {
                $resi = strtoupper(trim($data['no_resi']));
                $namaPengirim = strtolower(trim($data['pengirim']));
                $namaPenerima = trim($data['penerima']);
                $telepon = preg_replace('/\D/', '', $data['telepon_penerima']);
                $kota = trim($data['kota_tujuan']);
                $layanan = ucfirst(strtolower(trim($data['layanan'])));
                $status = trim($data['status']);
                $kodeKurir = strtoupper(trim($data['kode_kurir']));

                // Normalisasi nomor telepon.
                if (str_starts_with($telepon, '62')) {
                    $telepon = '0' . substr($telepon, 2);
                } elseif (str_starts_with($telepon, '8')) {
                    $telepon = '0' . $telepon;
                }

                // Validasi data dasar.
                if (
                    $resi === '' ||
                    $namaPengirim === '' ||
                    $namaPenerima === '' ||
                    $kota === '' ||
                    !preg_match('/^08[0-9]{8,13}$/', $telepon) ||
                    !in_array($layanan, ['Reguler', 'Express'], true) ||
                    !in_array($status, [
                        'Diterima',
                        'Transit',
                        'Dikirim',
                        'Terkirim',
                        'Gagal Kirim',
                        'Retur'
                    ], true)
                ) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Data paket tidak valid.'
                    ];
                    continue;
                }

                // Cegah nomor resi ganda.
                if (\App\Models\Paket::where('nomor_resi', $resi)->exists()) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Nomor resi sudah terdaftar.'
                    ];
                    continue;
                }

                // Cari pelanggan berdasarkan nama pengirim.
                $cocok = $pelanggan->filter(function ($item) use ($namaPengirim) {
                    return strtolower(trim($item->nama)) === $namaPengirim;
                });

                if ($cocok->count() !== 1) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => $cocok->isEmpty()
                            ? 'Pengirim tidak ditemukan di data pelanggan.'
                            : 'Nama pengirim ditemukan lebih dari satu.'
                    ];
                    continue;
                }

                $pengirim = $cocok->first();

                // Tentukan zona berdasarkan kota tujuan.
                $hasilZona = app(\App\Services\EkspedisiService::class)
                    ->getZona($kota);

                $zona = $hasilZona['zona'] ?? null;

                if (!$zona) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Zona kota tujuan tidak berhasil ditemukan.'
                    ];
                    continue;
                }

                // Periksa berat paket.
                $beratKosong = trim($data['berat_kg']) === ''
                    || !is_numeric($data['berat_kg'])
                    || (float) $data['berat_kg'] <= 0;

                $berat = $beratKosong
                    ? null
                    : (float) $data['berat_kg'];

                $tarifService = app(\App\Services\TarifService::class);
                $tarif = $tarifService->getTarif($zona);

                if (!$beratKosong && !$tarif) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Tarif aktif untuk zona tidak ditemukan.'
                    ];
                    continue;
                }

                $perhitungan = $beratKosong
                    ? null
                    : $tarifService->hitungOngkir($zona, $berat, $layanan);

                if (!$beratKosong && !$perhitungan) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Ongkir tidak dapat dihitung.'
                    ];
                    continue;
                }

                // Validasi tanggal.
                $tanggal = trim($data['tanggal_terima']);

                if (!strtotime($tanggal)) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Tanggal penerimaan tidak valid.'
                    ];
                    continue;
                }

                $nilaiCod = is_numeric($data['nilai_cod'])
                    ? (float) $data['nilai_cod']
                    : 0;

                // Cari kurir berdasarkan kode.
                $kurir = $kodeKurir !== ''
                    ? \App\Models\User::where('kode_kurir', $kodeKurir)
                        ->where('role', 'kurir')
                        ->first()
                    : null;

                if ($kodeKurir !== '' && !$kurir) {
                    $peringatan[] = "Baris {$nomorBaris}: kode kurir tidak ditemukan.";
                }

                \Illuminate\Support\Facades\DB::transaction(function () use (
                    $resi,
                    $pengirim,
                    $namaPenerima,
                    $telepon,
                    $kota,
                    $zona,
                    $berat,
                    $beratKosong,
                    $layanan,
                    $status,
                    $nilaiCod,
                    $tanggal,
                    $tarif,
                    $perhitungan,
                    $kurir,
                    $admin,
                    $nomorBaris,
                    &$peringatan
                ) {
                    $paket = \App\Models\Paket::create([
                        'pelanggan_id' => $pengirim->id,
                        'tarif_id' => $tarif?->id,
                        'nomor_resi' => $resi,
                        'nama_penerima' => $namaPenerima,
                        'telepon_penerima' => $telepon,
                        'alamat_penerima' => 'Tidak tersedia (data historis)',
                        'kota_tujuan' => $kota,
                        'zona' => $zona,
                        'zona_manual' => false,
                        'berat' => $berat,
                        'berat_tagihan' => $perhitungan['berat_tagihan'] ?? null,
                        'perlu_verifikasi' => $beratKosong,
                        'jenis_layanan' => $layanan,
                        'ongkir' => $perhitungan['ongkir'] ?? 0,
                        'status' => $status,
                        'nilai_cod' => $nilaiCod,
                        'biaya_cod' => 0,
                        'metode_pembayaran' => 'Tidak diketahui (data historis)',
                        'tanggal_masuk' => $tanggal
                    ]);

                    // Catat riwayat status.
                    if ($admin) {
                        \App\Models\RiwayatStatus::create([
                            'paket_id' => $paket->id,
                            'user_id' => $admin->id,
                            'status' => $status,
                            'catatan' => 'Import data paket historis.',
                            'tanggal_waktu' => $tanggal
                        ]);
                    } else {
                        $peringatan[] = "Baris {$nomorBaris}: riwayat status tidak tercatat karena belum ada akun pengguna.";
                    }

                    // Catat penugasan untuk paket yang sedang dikirim atau terkirim.
                    if ($kurir && in_array($status, ['Dikirim', 'Terkirim'], true)) {
                        $statusPenugasan = $status === 'Dikirim'
                            ? 'Aktif'
                            : 'Selesai';

                        $jumlahAktif = \App\Models\Penugasan::where(
                            'kurir_id',
                            $kurir->id
                        )->where('status_penugasan', 'Aktif')->count();

                        if ($statusPenugasan === 'Aktif' && $jumlahAktif >= 20) {
                            $peringatan[] = "Baris {$nomorBaris}: batas 20 paket aktif kurir tercapai; penugasan tidak dibuat.";
                        } else {
                            \App\Models\Penugasan::create([
                                'paket_id' => $paket->id,
                                'kurir_id' => $kurir->id,
                                'tanggal_penugasan' => $tanggal,
                                'status_penugasan' => $statusPenugasan
                            ]);
                        }
                    }
                });

                $berhasil++;

            } catch (\Throwable $e) {
                $dilewati[] = [
                    'baris' => $nomorBaris,
                    'alasan' => 'Gagal diproses: ' . $e->getMessage()
                ];
            }
        }

        return [
            'berhasil' => $berhasil,
            'jumlah_dilewati' => count($dilewati),
            'dilewati' => $dilewati,
            'peringatan' => $peringatan
        ];
    }

    public function importPaketDikirim(string $path): array
    {
        $hasil = $this->bacaCsv($path, [
            'kode_kurir',
            'penerima',
            'telepon_penerima',
            'alamat_penerima',
            'kota_tujuan',
            'zona',
            'berat_kg',
            'layanan'
        ]);

        $kurir = \App\Models\User::where('kode_kurir', 'KUR-02')
            ->where('role', 'kurir')
            ->first();

        $pengirim = \App\Models\Pelanggan::find(4);

        if (!$kurir || !$pengirim) {
            throw new RuntimeException(
                'Kurir KUR-02 atau pelanggan Syifa tidak ditemukan.'
            );
        }

        $admin = \App\Models\User::where('role', 'admin')->first()
            ?? \App\Models\User::first();

        $jumlahAktif = \App\Models\Penugasan::where(
            'kurir_id',
            $kurir->id
        )->where('status_penugasan', 'Aktif')->count();

        $berhasil = 0;
        $dilewati = $hasil['dilewati'];
        $peringatan = [];

        $tarifService = app(\App\Services\TarifService::class);

        foreach ($hasil['data'] as $baris) {
            $data = $baris['data'];
            $nomorBaris = $baris['nomor_baris'];

            try {
                if ($jumlahAktif >= 20) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Batas 20 paket aktif KUR-02 tercapai.'
                    ];
                    continue;
                }

                if (strtoupper(trim($data['kode_kurir'])) !== 'KUR-02') {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Kode kurir bukan KUR-02.'
                    ];
                    continue;
                }

                $namaPenerima = trim($data['penerima']);
                $telepon = preg_replace('/\D/', '', $data['telepon_penerima']);
                $alamat = trim($data['alamat_penerima']);
                $kota = trim($data['kota_tujuan']);
                $zona = (int) $data['zona'];
                $berat = (float) $data['berat_kg'];
                $layanan = ucfirst(strtolower(trim($data['layanan'])));

                if (
                    $namaPenerima === '' ||
                    $alamat === '' ||
                    $kota === '' ||
                    !preg_match('/^08[0-9]{8,13}$/', $telepon) ||
                    $zona < 1 ||
                    $zona > 3 ||
                    $berat <= 0 ||
                    !in_array($layanan, ['Reguler', 'Express'], true)
                ) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Data paket tidak valid.'
                    ];
                    continue;
                }

                $resi = 'DEMO-KUR02-' . str_pad(
                    (string) $nomorBaris,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                if (\App\Models\Paket::where('nomor_resi', $resi)->exists()) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Nomor resi demo sudah terdaftar.'
                    ];
                    continue;
                }

                $tarif = $tarifService->getTarif($zona);

                if (!$tarif) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Tarif zona tidak ditemukan.'
                    ];
                    continue;
                }

                $perhitungan = $tarifService->hitungOngkir(
                    $zona,
                    $berat,
                    $layanan
                );

                if (!$perhitungan) {
                    $dilewati[] = [
                        'baris' => $nomorBaris,
                        'alasan' => 'Ongkir tidak dapat dihitung.'
                    ];
                    continue;
                }

                \Illuminate\Support\Facades\DB::transaction(function () use (
                    $resi,
                    $pengirim,
                    $kurir,
                    $admin,
                    $namaPenerima,
                    $telepon,
                    $alamat,
                    $kota,
                    $zona,
                    $berat,
                    $layanan,
                    $tarif,
                    $perhitungan
                ) {
                    $tanggal = now()->toDateTimeString();

                    $paket = \App\Models\Paket::create([
                        'pelanggan_id' => $pengirim->id,
                        'tarif_id' => $tarif->id,
                        'nomor_resi' => $resi,
                        'nama_penerima' => $namaPenerima,
                        'telepon_penerima' => $telepon,
                        'alamat_penerima' => $alamat,
                        'kota_tujuan' => $kota,
                        'zona' => $zona,
                        'zona_manual' => false,
                        'berat' => $berat,
                        'berat_tagihan' => $perhitungan['berat_tagihan'],
                        'perlu_verifikasi' => false,
                        'jenis_layanan' => $layanan,
                        'ongkir' => $perhitungan['ongkir'],
                        'nilai_cod' => 0,
                        'biaya_cod' => 0,
                        'metode_pembayaran' => 'Tidak diketahui (data demo)',
                        'status' => 'Dikirim',
                        'jumlah_gagal' => 0,
                        'tanggal_masuk' => $tanggal
                    ]);

                    \App\Models\RiwayatStatus::create([
                        'paket_id' => $paket->id,
                        'user_id' => $admin->id,
                        'status' => 'Dikirim',
                        'catatan' => 'Import paket demo KUR-02.',
                        'tanggal_waktu' => $tanggal
                    ]);

                    \App\Models\Penugasan::create([
                        'paket_id' => $paket->id,
                        'kurir_id' => $kurir->id,
                        'tanggal_penugasan' => $tanggal,
                        'status_penugasan' => 'Aktif'
                    ]);
                });

                $berhasil++;
                $jumlahAktif++;

            } catch (\Throwable $e) {
                $dilewati[] = [
                    'baris' => $nomorBaris,
                    'alasan' => 'Gagal diproses: ' . $e->getMessage()
                ];
            }
        }

        return [
            'berhasil' => $berhasil,
            'jumlah_dilewati' => count($dilewati),
            'dilewati' => $dilewati,
            'peringatan' => $peringatan
        ];
    }
}