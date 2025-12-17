@extends('layouts.app')

@section('content')

{{-- ==================================================================== --}}
{{-- 1. CSS KHUSUS CETAK (PERBAIKAN HALAMAN PUTIH)                        --}}
{{-- ==================================================================== --}}
<style>
    /* A. TAMPILAN MONITOR (NORMAL) */
    #kop-surat, #tanda-tangan, .judul-cetak { display: none; }

    /* B. TAMPILAN SAAT DICETAK (PRINT PREVIEW) */
    @media print {
        /* 1. PENGATURAN KERTAS & RESET BODY */
        @page { size: A4; margin: 1cm; }
        
        html, body {
            width: 100%;
            height: auto;
            margin: 0;
            padding: 0;
            background-color: white !important;
            overflow: visible !important; /* Penting agar tidak terpotong */
        }

        /* 2. SEMBUNYIKAN ELEMENT DASHBOARD (Tanpa menyembunyikan body) */
        /* Kita sembunyikan pembungkus utamanya saja */
        #wrapper { display: none !important; }
        
        /* Sembunyikan elemen dashboard lainnya untuk jaga-jaga */
        nav, header, footer, .sidebar, .scroll-to-top, .btn, .no-print, .card-header { 
            display: none !important; 
        }

        /* 3. ATUR AREA CETAK */
        #area-cetak {
            display: block !important;
            visibility: visible !important;
            position: absolute !important; /* Gunakan ABSOLUTE, jangan FIXED */
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            z-index: 9999;
            background-color: white !important;
            color: black !important;
        }

        /* 4. PASTIKAN LAYOUT FLEX & TABLE TETAP RAPI */
        #kop-surat { 
            display: flex !important; 
            align-items: center; 
            justify-content: center;
            border-bottom: 3px double black;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        
        #tanda-tangan { 
            display: flex !important; 
            margin-top: 50px; 
            justify-content: space-between; /* Agar kiri kanan pas */
        }
        
        /* Grid System Hack untuk Print */
        .row { display: flex !important; flex-wrap: nowrap !important; width: 100%; }
        .col-2 { width: 16%; flex: 0 0 16%; }
        .col-8 { width: 66%; flex: 0 0 66%; }
        .col-4 { width: 33%; flex: 0 0 33%; }

        /* 5. STYLE FONT & TABEL */
        * { font-family: "Times New Roman", Times, serif !important; color: black !important; }
        
        table { width: 100% !important; border-collapse: collapse !important; border: 1px solid black !important; }
        th, td { border: 1px solid black !important; padding: 5px !important; font-size: 11pt !important; }
        
        /* Sembunyikan kolom aksi saat print */
        .kolom-aksi { display: none !important; }
        
        /* Hilangkan border card bawaan */
        .card { border: none !important; box-shadow: none !important; }
        .card-body { padding: 0 !important; }
        
        .judul-cetak { display: block !important; text-align: center; margin-bottom: 20px; font-weight: bold; font-size: 14pt; text-decoration: underline;}
    }
</style>

{{-- Wrapper ID #area-cetak ini yang akan menjadi "Kertas" saat diprint --}}
<div class="container-fluid" id="area-cetak">

    {{-- ==================================================================== --}}
    {{-- 2. KOP SURAT (Hanya Muncul Saat Print)                               --}}
    {{-- ==================================================================== --}}
    <div id="kop-surat" class="row">
        <div class="col-2 text-center">
             {{-- Ganti URL ini dengan logo instansi Anda --}}
             {{-- Tips: Gunakan logo hitam putih jika ada, atau biarkan berwarna --}}
            <img src="https://via.placeholder.com/100" alt="Logo" style="width: 80px;">
        </div>
        <div class="col-8 text-center">
            <h4 style="font-weight: bold; font-size: 16pt; margin: 0; text-transform: uppercase;">PT. PERTAMINA PATRA NIAGA</h4>
            <h5 style="font-weight: bold; font-size: 14pt; margin: 0;">INTEGRATED TERMINAL BANJARMASIN</h5>
            <small style="font-size: 10pt;">Jl. Kuin Selatan, Banjarmasin, Kalimantan Selatan</small>
        </div>
        <div class="col-2"></div> {{-- Spacer kanan --}}
    </div>

    {{-- ==================================================================== --}}
    {{-- 3. HEADER WEBSITE (Judul & Tombol - Hilang Saat Print)               --}}
    {{-- ==================================================================== --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">{{ $title ?? 'Laporan Sarpras' }}</h1>
        <div>
            <button class="btn btn-primary btn-sm shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Resmi
            </button>
        </div>
    </div>

    {{-- JUDUL KHUSUS CETAK (Agar judul tetap muncul di kertas) --}}
    <div class="judul-cetak">
        {{ $title ?? 'LAPORAN CHECKLIST' }}
        <p style="margin: 0; font-size: 11pt; font-weight: normal; text-decoration: none;">Dicetak pada: {{ date('d F Y') }}</p>
    </div>

    {{-- ==================================================================== --}}
    {{-- 4. TABEL DATA                                                        --}}
    {{-- ==================================================================== --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 no-print">
            <h6 class="m-0 font-weight-bold text-primary">Data Hasil Pengecekan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="15%">Waktu & Petugas</th>
                            <th width="20%">Nama Aset</th>
                            <th width="30%">Detail & Catatan</th>
                            {{-- Class 'kolom-aksi' akan disembunyikan CSS saat print --}}
                            <th width="15%" class="kolom-aksi text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporan as $index => $row)
                        <tr>
                            <td class="text-center align-middle">{{ $index + 1 }}</td>

                            {{-- Kolom Waktu & Petugas --}}
                            <td class="align-middle">
                                <span class="font-weight-bold">{{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y') }}</span><br>
                                <small class="no-print text-muted">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</small>
                                <div class="small mt-1">{{ $row->pegawai->nama ?? 'Unknown' }}</div>
                            </td>

                            {{-- Kolom Nama Aset --}}
                            <td class="align-middle">
                                <strong>{{ $row->sarpras->nama_aset ?? '-' }}</strong><br>
                                <small class="no-print badge badge-light border">{{ $row->sarpras->kode_qr ?? '-' }}</small>
                            </td>

                            {{-- Kolom Detail & Status --}}
                            <td class="align-middle">
                                @if(!empty($row->keterangan_umum))
                                    {{-- Tampilan Web --}}
                                    <div class="alert alert-warning p-1 mb-1 small no-print">
                                        {{ $row->keterangan_umum }}
                                    </div>
                                    {{-- Tampilan Cetak --}}
                                    <div class="d-none d-print-block font-italic text-danger" style="color: black !important; font-weight: bold;">
                                        Catatan: "{{ $row->keterangan_umum }}"
                                    </div>
                                @else
                                    <span class="badge badge-success no-print">Normal</span>
                                    <span class="d-none d-print-block">Baik</span>
                                @endif

                                @if($row->foto_bukti)
                                    <div class="no-print mt-1">
                                        <a href="{{ asset('storage/'.$row->foto_bukti) }}" target="_blank" class="small">Lihat Foto</a>
                                    </div>
                                @endif
                            </td>

                            {{-- KOLOM AKSI (EDIT & HAPUS) --}}
                            <td class="text-center align-middle kolom-aksi">
                                
                                {{-- Tombol Edit --}}
                                <a href="{{ route('checklist.edit', $row->id) }}" class="btn btn-warning btn-sm mb-2 btn-block">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('checklist.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-block">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                                    </button>
                                </form>
                                
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center p-5 text-muted">
                                Tidak ada data checklist ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ==================================================================== --}}
    {{-- 5. TANDA TANGAN (Hanya Muncul Saat Print)                            --}}
    {{-- ==================================================================== --}}
    <div id="tanda-tangan" class="row">
        <div class="col-4 text-center">
            <br><p>Mengetahui,<br>Supervisor HSSE</p>
            <br><br><br>
            <p style="text-decoration: underline; font-weight: bold;">( .................................... )</p>
        </div>
        <div class="col-4"></div> {{-- Spacer tengah --}}
        <div class="col-4 text-center">
            <p>Banjarmasin, {{ date('d F Y') }}<br>Dibuat Oleh,</p>
            <br><br><br>
            <p style="text-decoration: underline; font-weight: bold;">{{ Auth::user()->name ?? 'Petugas' }}</p>
        </div>
    </div>

</div>
@endsection