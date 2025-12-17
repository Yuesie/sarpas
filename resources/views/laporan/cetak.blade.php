<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Bulanan</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: black; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 6px; font-size: 11pt; text-align: left; }
        th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .kop-surat { display: flex; border-bottom: 3px double black; margin-bottom: 20px; padding-bottom: 10px; align-items: center; }
        .logo { width: 80px; height: auto; }
        .judul { text-align: center; flex: 1; }
        .ttd-container { display: flex; justify-content: space-between; margin-top: 50px; }
        .ttd-box { text-align: center; width: 30%; }
        
        @media print {
            @page { size: A4; margin: 1.5cm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()"> {{-- Otomatis muncul popup print saat dibuka --}}

    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <div style="width: 15%; text-align: center;">
            {{-- Pastikan gambar logo ada, atau hapus img tag ini jika error --}}
            <img src="{{ asset('img/logo-pertamina.png') }}" class="logo" alt="Logo"> 
        </div>
        <div class="judul">
            <h2 style="margin:0; text-transform: uppercase;">PT. PERTAMINA PATRA NIAGA</h2>
            <h3 style="margin:0;">INTEGRATED TERMINAL BANJARMASIN</h3>
            <small>Jl. Kuin Selatan, Banjarmasin, Kalimantan Selatan</small>
        </div>
    </div>

    {{-- JUDUL LAPORAN --}}
    <div class="text-center">
        <h3 style="text-decoration: underline; margin-bottom: 5px;">LAPORAN CHECKLIST BULANAN</h3>
        <p>Periode: {{ $periodeLabel }}</p>
    </div>

    {{-- TABEL DATA --}}
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th>Nama Sarpras</th>
                <th>Lokasi</th>
                <th>Tanggal Cek</th>
                <th>Kondisi</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                    <b>{{ $row->sarpras->nama_aset ?? '-' }}</b><br>
                    <small>{{ $row->sarpras->kode_qr ?? '' }}</small>
                </td>
                <td>{{ $row->sarpras->lokasi ?? '-' }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y') }}</td>
                <td class="text-center">
                    @if($row->keterangan_umum)
                        RUSAK <br> <small><i>"{{ Str::limit($row->keterangan_umum, 20) }}"</i></small>
                    @else
                        BAIK
                    @endif
                </td>
                <td>{{ $row->pegawai->nama ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="ttd-container">
        <div class="ttd-box">
            <p>Mengetahui,<br>Supervisor HSSE</p>
            <br><br><br>
            <p style="text-decoration: underline; font-weight: bold;">( ........................... )</p>
        </div>
        <div class="ttd-box">
            <p>Banjarmasin, {{ date('d F Y') }}<br>Dibuat Oleh,</p>
            <br><br><br>
            <p style="text-decoration: underline; font-weight: bold;">{{ Auth::user()->name ?? 'Petugas' }}</p>
        </div>
    </div>

</body>
</html>