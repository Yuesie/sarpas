@extends('layouts.app')

@section('content')

{{-- CSS KHUSUS CETAK (ANTI-BLANK) --}}
<style>
    #kop-surat, #tanda-tangan, .judul-cetak { display: none; }

    @media print {
        @page { size: A4; margin: 1cm; }
        html, body { width: 100%; height: 100%; background-color: white !important; margin: 0; padding: 0; }
        
        body * { visibility: hidden; }
        #area-cetak, #area-cetak * { visibility: visible !important; }
        
        #area-cetak {
            position: absolute !important; top: 0 !important; left: 0 !important; width: 100% !important;
            z-index: 999999 !important; background-color: white !important; color: black !important;
        }

        #kop-surat { 
            display: flex !important; align-items: center; justify-content: center;
            border-bottom: 3px double black; margin-bottom: 20px; padding-bottom: 10px;
        }
        
        .row { display: flex !important; flex-wrap: nowrap !important; width: 100%; visibility: visible !important; }
        .col-2 { width: 16%; flex: 0 0 16%; visibility: visible !important; }
        .col-8 { width: 66%; flex: 0 0 66%; visibility: visible !important; }
        .col-4 { width: 33%; flex: 0 0 33%; visibility: visible !important; }

        #tanda-tangan { display: flex !important; margin-top: 50px; justify-content: space-between; }
        
        * { font-family: "Times New Roman", Times, serif !important; color: black !important; }
        table { width: 100% !important; border-collapse: collapse !important; border: 1px solid black !important; }
        th, td { border: 1px solid black !important; padding: 5px !important; font-size: 11pt !important; }
        
        /* Sembunyikan elemen web termasuk KOLOM AKSI */
        .no-print, .btn, nav, footer, form, .card-header, .kolom-aksi { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .judul-cetak { display: block !important; text-align: center; margin-bottom: 20px; font-weight: bold; font-size: 14pt; text-decoration: underline;}
    }
</style>

<div class="container-fluid" id="area-cetak">

    {{-- KOP SURAT --}}
    <div id="kop-surat" class="row">
        <div class="col-2 text-center">
            <img src="{{ asset('img/logo-pertamina.png') }}" alt="Logo" style="width: 80px;">
        </div>
        <div class="col-8 text-center">
            <h4 style="font-weight: bold; font-size: 16pt; margin: 0; text-transform: uppercase;">PT. PERTAMINA PATRA NIAGA</h4>
            <h5 style="font-weight: bold; font-size: 14pt; margin: 0;">INTEGRATED TERMINAL BANJARMASIN</h5>
            <small style="font-size: 10pt;">Jl. Kuin Selatan, Banjarmasin, Kalimantan Selatan</small>
        </div>
        <div class="col-2"></div>
    </div>

    {{-- JUDUL HALAMAN (WEB) --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">Laporan Tahunan</h1>
    </div>

    {{-- FILTER --}}
    <div class="card shadow mb-4 no-print">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">Filter Periode Tahunan</h6>
        </div>
        <div class="card-body">
            <form class="form-inline" method="GET" action="{{ route('laporan.tahunan') }}">
                <label for="filterYear" class="mr-2 font-weight-bold">Pilih Tahun:</label>
                <select name="tahun" id="filterYear" class="form-control mr-3" required>
                    @for ($y = date('Y'); $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>

                <button type="submit" class="btn btn-warning text-white mr-2"><i class="fas fa-filter mr-1"></i> Tampilkan</button>
                <button type="button" class="btn btn-dark mr-2" onclick="window.print()"><i class="fas fa-print mr-1"></i> Cetak</button>
                <a href="{{ route('laporan.tahunan') }}" class="btn btn-secondary">Reset</a>
            </form>
        </div>
    </div>

    {{-- JUDUL CETAK --}}
    <div class="judul-cetak">
        LAPORAN CHECKLIST TAHUNAN
        <p style="margin: 0; font-size: 11pt; font-weight: normal; text-decoration: none;">
            Periode Tahun: {{ request('tahun', date('Y')) }}
        </p>
    </div>

    {{-- TABEL DATA --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 no-print">
            <h6 class="m-0 font-weight-bold text-warning">Ringkasan Checklist Tahun {{ request('tahun', date('Y')) }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th width="20%">Nama Aset</th>
                            <th width="15%">Lokasi</th>
                            <th width="15%">Tanggal Cek</th>
                            <th width="25%">Kondisi</th>
                            {{-- KOLOM AKSI --}}
                            <th width="20%" class="kolom-aksi text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $index => $row)
                        <tr>
                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                            <td class="align-middle">
                                <strong>{{ $row->sarpras->nama_aset ?? 'Aset Terhapus' }}</strong><br>
                                <small class="no-print badge badge-light border">{{ $row->sarpras->kode_qr ?? '-' }}</small>
                            </td>
                            <td class="align-middle">{{ $row->sarpras->lokasi ?? '-' }}</td>
                            <td class="text-center align-middle">
                                {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y') }}
                            </td>
                            <td class="align-middle">
                                @if($row->keterangan_umum)
                                    <div class="alert alert-warning p-1 mb-1 small no-print">
                                        <i class="fas fa-times-circle mr-1"></i> Masalah: {{ $row->keterangan_umum }}
                                    </div>
                                    <div class="d-none d-print-block font-italic text-danger">Masalah: "{{ $row->keterangan_umum }}"</div>
                                @else
                                    <span class="badge badge-success no-print"><i class="fas fa-check-circle mr-1"></i> Bagus</span>
                                    <span class="d-none d-print-block">Bagus</span>
                                @endif
                            </td>

                            {{-- KOLOM AKSI DIPERBAIKI --}}
                            <td class="text-center align-middle kolom-aksi">
                                <a href="{{ route('checklist.edit', $row->id) }}" class="btn btn-warning btn-sm mb-2 btn-block">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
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
                            <td colspan="6" class="text-center p-5 text-muted">Tidak ada data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TANDA TANGAN --}}
    <div id="tanda-tangan" class="row">
        <div class="col-4 text-center">
            <br><p>Mengetahui,<br>Supervisor HSSE</p>
            <br><br><br><p style="text-decoration: underline; font-weight: bold;">( .................................... )</p>
        </div>
        <div class="col-4"></div>
        <div class="col-4 text-center">
            <p>Banjarmasin, {{ date('d F Y') }}<br>Dibuat Oleh,</p>
            <br><br><br><p style="text-decoration: underline; font-weight: bold;">{{ Auth::user()->name ?? 'Petugas' }}</p>
        </div>
    </div>
</div>
@endsection